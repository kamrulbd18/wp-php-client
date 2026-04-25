<?php
require_once '../includes/api.php';

$title = htmlspecialchars($_POST['title']);
$content = htmlspecialchars($_POST['content']);
$category = $_POST['category'];
$status = $_POST['status'];

$imageId = null;

if (!empty($_FILES['image']['tmp_name'])) {
    $imageId = uploadImage($_FILES['image']['tmp_name']);
}

createPost($title, $content, $category, $status, $imageId);

header("Location: index.php");
exit;