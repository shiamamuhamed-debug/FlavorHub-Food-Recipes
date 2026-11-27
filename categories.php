<?php
require_once 'db.php';
$pageTitle = 'Manage Categories';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($name === '') {
        $error = "Category name is required.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO categories (name, description) VALUES (:name, :description)");
        $stmt->execute([':name' => $name, ':description' => $description]);
        $success = "Category '$name' added successfully!";
    }
}

$categories = $pdo->query("SELECT categories.*, COUNT(posts.id) AS post_count 
                           FROM categories 
                           LEFT JOIN posts ON categories.id = posts.category_id 
                           GROUP BY categories.id 
                           ORDER BY categories.id ASC")->fetchAll();

include 'header.php';
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-tags text-success me-2"></i>Manage Categories</h2>
        <a href="admin.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i> Back to Dashboard</a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3">Add New Category</h5>
                <form method="POST" action="categories.php">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category Name *</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Seafood, Drinks, Breakfast" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Short description of this food category..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-brand w-100"><i class="bi bi-plus-circle me-1"></i> Save Category</button>
                </form>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">Existing Categories (<?php echo count($categories); ?>)</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Category Name</th>
                                <th>Description</th>
                                <th>Recipes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $cat): ?>
                                <tr>
                                    <td><?php echo $cat['id']; ?></td>
                                    <td class="fw-bold text-dark"><?php echo htmlspecialchars($cat['name']); ?></td>
                                    <td class="small text-muted"><?php echo htmlspecialchars($cat['description']); ?></td>
                                    <td><span class="badge bg-secondary rounded-pill"><?php echo $cat['post_count']; ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
