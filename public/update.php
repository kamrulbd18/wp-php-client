<?php
require_once '../includes/api.php';

updatePost(
    $_POST['id'],
    $_POST['title'],
    $_POST['content'],
    $_POST['category'],
    $_POST['status']
);

header("Location: index.php");
exit;