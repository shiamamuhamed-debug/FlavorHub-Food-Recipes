<?php
require_once 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT posts.*, categories.name AS category_name 
                       FROM posts 
                       INNER JOIN categories ON posts.category_id = categories.id 
                       WHERE posts.id = :id");
$stmt->execute([':id' => $id]);
$post = $stmt->fetch();

if (!$post) {
    header("Location: index.php");
    exit;
}

$pageTitle = $post['title'];
include 'header.php';
?>

<div class="container my-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item"><a href="index.php?category=<?php echo $post['category_id']; ?>" class="text-decoration-none"><?php echo htmlspecialchars($post['category_name']); ?></a></li>
            <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($post['title']); ?></li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="row g-0">
            <div class="col-lg-5">
                <img src="<?php echo htmlspecialchars($post['image_url']); ?>" class="img-fluid h-100 w-100 object-fit-cover" style="min-height: 320px;" alt="<?php echo htmlspecialchars($post['title']); ?>" onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=80'">
            </div>
            <div class="col-lg-7 p-4 p-md-5">
                <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
                    <span class="badge badge-category fs-6"><?php echo htmlspecialchars($post['category_name']); ?></span>
                    <span class="badge bg-light text-dark border"><i class="bi bi-clock me-1"></i>Prep Time: <?php echo htmlspecialchars($post['prep_time']); ?></span>
                    <span class="badge bg-light text-muted border"><i class="bi bi-calendar3 me-1"></i><?php echo date('M d, Y', strtotime($post['created_at'])); ?></span>
                </div>

                <h1 class="fw-bold mb-4"><?php echo htmlspecialchars($post['title']); ?></h1>

                <div class="mb-4">
                    <h4 class="fw-bold text-success border-bottom pb-2"><i class="bi bi-basket2 me-2"></i>Ingredients</h4>
                    <ul class="list-group list-group-flush mt-2">
                        <?php 
                        $ingredientsList = explode(',', $post['ingredients']);
                        foreach ($ingredientsList as $item): 
                            if (trim($item) !== ''):
                        ?>
                            <li class="list-group-item px-0"><i class="bi bi-check2-circle text-success me-2"></i><?php echo htmlspecialchars(trim($item)); ?></li>
                        <?php 
                            endif;
                        endforeach; 
                        ?>
                    </ul>
                </div>

                <div class="mb-4">
                    <h4 class="fw-bold text-danger border-bottom pb-2"><i class="bi bi-list-ol me-2"></i>Cooking Instructions</h4>
                    <div class="mt-3 lh-lg text-dark">
                        <?php echo nl2br(htmlspecialchars($post['instructions'])); ?>
                    </div>
                </div>

                <a href="index.php" class="btn btn-outline-secondary mt-2">
                    <i class="bi bi-arrow-left me-1"></i> Back to All Recipes
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
