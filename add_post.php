<?php
require_once 'db.php';
$pageTitle = 'Add New Recipe';
$error = '';

$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $prep_time = trim($_POST['prep_time'] ?? '30 mins');
    $ingredients = trim($_POST['ingredients'] ?? '');
    $instructions = trim($_POST['instructions'] ?? '');
    $image_url = trim($_POST['image_url'] ?? '');
    $status = in_array($_POST['status'] ?? '', ['published', 'draft']) ? $_POST['status'] : 'published';

    if ($image_url === '') {
        $image_url = 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=80';
    }

    if ($title === '' || $category_id <= 0 || $ingredients === '' || $instructions === '') {
        $error = "Please fill in all required fields.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO posts (category_id, title, ingredients, instructions, prep_time, image_url, status) 
                               VALUES (:cat, :title, :ing, :inst, :prep, :img, :status)");
        $stmt->execute([
            ':cat' => $category_id,
            ':title' => $title,
            ':ing' => $ingredients,
            ':inst' => $instructions,
            ':prep' => $prep_time,
            ':img' => $image_url,
            ':status' => $status
        ]);
        header("Location: admin.php?msg=added");
        exit;
    }
}

include 'header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold"><i class="bi bi-plus-square text-warning me-2"></i>Add New Recipe</h2>
                <a href="admin.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i> Back to Dashboard</a>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">
                <form method="POST" action="add_post.php">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Recipe Title *</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Homemade Margherita Pizza" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Category *</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">-- Select Category --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Prep Time</label>
                            <input type="text" name="prep_time" class="form-control" value="30 mins" placeholder="e.g. 45 mins">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Status *</label>
                            <select name="status" class="form-select">
                                <option value="published" selected>Published</option>
                                <option value="draft">Draft</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Image URL (Optional)</label>
                        <input type="url" name="image_url" class="form-control" placeholder="https://example.com/food.jpg">
                        <div class="form-text">Leave blank to use a default food cover image.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Ingredients (comma-separated) *</label>
                        <textarea name="ingredients" class="form-control" rows="3" placeholder="2 cups flour, 1 tsp yeast, 1 cup warm water, 2 tbsp olive oil..." required></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Cooking Instructions *</label>
                        <textarea name="instructions" class="form-control" rows="5" placeholder="Step 1: Mix dry ingredients...&#10;Step 2: Knead the dough..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-brand btn-lg w-100">
                        <i class="bi bi-check2-circle me-1"></i> Publish Recipe
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
