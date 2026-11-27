<?php
require_once 'db.php';
$pageTitle = 'Home';

$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
$selectedCat = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$searchQuery = isset($_GET['search']) ? trim($_GET['search']) : '';

$sql = "SELECT posts.*, categories.name AS category_name 
        FROM posts 
        INNER JOIN categories ON posts.category_id = categories.id 
        WHERE posts.status = 'published'";
$params = [];

if ($selectedCat > 0) {
    $sql .= " AND posts.category_id = :cat_id";
    $params[':cat_id'] = $selectedCat;
}
if ($searchQuery !== '') {
    $sql .= " AND (posts.title LIKE :search OR posts.ingredients LIKE :search)";
    $params[':search'] = '%' . $searchQuery . '%';
}

$sql .= " ORDER BY posts.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$posts = $stmt->fetchAll();

include 'header.php';
?>

<section class="hero-section text-center shadow-sm">
    <div class="container">
        <h1 class="display-5 fw-bold mb-2">Discover &amp; Share Delicious Recipes</h1>
        <p class="lead mb-4 opacity-90">Explore homemade dishes, traditional sweets, and healthy meals step by step.</p>
        <form method="GET" action="index.php" class="row g-2 justify-content-center">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control form-control-lg" placeholder="Search recipes or ingredients..." value="<?php echo htmlspecialchars($searchQuery); ?>">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-dark btn-lg px-4"><i class="bi bi-search me-1"></i> Search</button>
            </div>
        </form>
    </div>
</section>

<div class="container">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
        <div class="d-flex flex-wrap gap-2">
            <a href="index.php" class="btn btn-sm <?php echo $selectedCat === 0 ? 'btn-brand' : 'btn-outline-secondary'; ?> rounded-pill px-3">All Recipes</a>
            <?php foreach ($categories as $cat): ?>
                <a href="index.php?category=<?php echo $cat['id']; ?>" class="btn btn-sm <?php echo $selectedCat === (int)$cat['id'] ? 'btn-brand' : 'btn-outline-secondary'; ?> rounded-pill px-3">
                    <?php echo htmlspecialchars($cat['name']); ?>
                </a>
            <?php endforeach; ?>
        </div>
        <span class="text-muted small">Showing <strong><?php echo count($posts); ?></strong> recipe(s)</span>
    </div>

    <?php if (empty($posts)): ?>
        <div class="alert alert-warning text-center py-5 rounded-4">
            <i class="bi bi-emoji-frown fs-1 d-block mb-2"></i>
            <h5>No recipes found!</h5>
            <p class="mb-3">Try clearing your search filter or add a new recipe from the dashboard.</p>
            <a href="index.php" class="btn btn-outline-dark btn-sm">Reset Filters</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($posts as $post): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card recipe-card h-100">
                        <img src="<?php echo htmlspecialchars($post['image_url']); ?>" class="recipe-img" alt="<?php echo htmlspecialchars($post['title']); ?>" onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=80'">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge badge-category"><?php echo htmlspecialchars($post['category_name']); ?></span>
                                <small class="text-muted"><i class="bi bi-clock me-1"></i><?php echo htmlspecialchars($post['prep_time']); ?></small>
                            </div>
                            <h5 class="card-title fw-bold mb-2"><?php echo htmlspecialchars($post['title']); ?></h5>
                            <p class="card-text text-muted small flex-grow-1">
                                <?php echo htmlspecialchars(mb_strimwidth($post['instructions'], 0, 105, '...')); ?>
                            </p>
                            <a href="post.php?id=<?php echo $post['id']; ?>" class="btn btn-brand w-100 mt-3">
                                View Full Recipe <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
