<?php
require_once '../includes/api.php';
include '../templates/header.php';

$id = $_GET['id'];
$post = getPost($id);
$categories = getCategories();
?>

<h2 class="mb-4">Edit Post</h2>
<form method="POST" action="update.php" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?php echo $id; ?>">

    <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" value="<?php echo $post['title']['rendered']; ?>" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Content</label>
        <textarea name="content" class="form-control" rows="5"><?php echo $post['content']['rendered']; ?></textarea>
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

    <button class="btn btn-success">Submit</button>

</form>

<?php include '../templates/footer.php'; ?>