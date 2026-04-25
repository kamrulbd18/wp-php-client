<?php
require_once '../includes/api.php';
include '../templates/header.php';

$categories = getCategories();
?>

<h2 class="mb-4">Create Post</h2>

    <form method="POST" action="store.php" enctype="multipart/form-data">

    <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Content</label>
        <textarea name="content" class="form-control" rows="5"></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Category</label>
        <select name="category" class="form-select">
            <?php foreach ($categories as $cat): ?>
            <option value="<?php echo $cat['id']; ?>">
                <?php echo $cat['name']; ?>
            </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
            <option value="publish">Publish</option>
            <option value="draft">Draft</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Featured Image</label>
        <input type="file" name="image" class="form-control">
    </div>

    <button class="btn btn-success">Submit</button>

</form>

<?php include '../templates/footer.php'; ?>