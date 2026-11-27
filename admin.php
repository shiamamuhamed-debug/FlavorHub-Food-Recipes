<?php
require_once 'db.php';
$pageTitle = 'Admin Dashboard';

$totalPosts = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$totalCats = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();

$stmt = $pdo->query("SELECT posts.*, categories.name AS category_name 
                     FROM posts 
                     INNER JOIN categories ON posts.category_id = categories.id 
                     ORDER BY posts.created_at DESC");
$posts = $stmt->fetchAll();

include 'header.php';
?>

<div class="container my-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1"><i class="bi bi-speedometer2 text-warning me-2"></i>Administration Dashboard</h2>
            <p class="text-muted mb-0">Manage your recipes, categories, and published content.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="categories.php" class="btn btn-outline-dark"><i class="bi bi-tags me-1"></i> Manage Categories</a>
            <a href="add_post.php" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i> Add New Recipe</a>
        </div>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?php 
                if ($_GET['msg'] === 'added') echo "New recipe added successfully!";
                elseif ($_GET['msg'] === 'deleted') echo "Recipe deleted successfully!";
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm bg-white p-3 rounded-4">
                <div class="d-flex align-items-center">
                    <div class="bg-warning bg-opacity-25 text-warning p-3 rounded-3 me-3">
                        <i class="bi bi-journal-richtext fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0">Total Recipes</h6>
                        <h3 class="fw-bold mb-0"><?php echo $totalPosts; ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm bg-white p-3 rounded-4">
                <div class="d-flex align-items-center">
                    <div class="bg-success bg-opacity-25 text-success p-3 rounded-3 me-3">
                        <i class="bi bi-grid fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0">Total Categories</h6>
                        <h3 class="fw-bold mb-0"><?php echo $totalCats; ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">All Recipes</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Recipe Title</th>
                        <th>Category</th>
                        <th>Prep Time</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($posts)): ?>
                        <tr><td colspan="7" class="text-center py-4 text-muted">No recipes found. Click "Add New Recipe" to get started.</td></tr>
                    <?php else: ?>
                        <?php foreach ($posts as $post): ?>
                            <tr>
                                <td><?php echo $post['id']; ?></td>
                                <td class="fw-semibold"><?php echo htmlspecialchars($post['title']); ?></td>
                                <td><span class="badge badge-category"><?php echo htmlspecialchars($post['category_name']); ?></span></td>
                                <td><?php echo htmlspecialchars($post['prep_time']); ?></td>
                                <td>
                                    <span class="badge <?php echo $post['status'] === 'published' ? 'bg-success' : 'bg-secondary'; ?>">
                                        <?php echo ucfirst($post['status']); ?>
                                    </span>
                                </td>
                                <td class="small text-muted"><?php echo date('Y-m-d', strtotime($post['created_at'])); ?></td>
                                <td class="text-end">
                                    <a href="post.php?id=<?php echo $post['id']; ?>" class="btn btn-sm btn-outline-primary" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="delete_post.php?id=<?php echo $post['id']; ?>" 
                                       class="btn btn-sm btn-outline-danger" 
                                       title="Delete"
                                       onclick="return confirm('Are you sure you want to delete this recipe? This action cannot be undone.');">
                                        <i class="bi bi-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
