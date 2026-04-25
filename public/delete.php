<?php
require_once '../includes/api.php';

deletePost($_GET['id']);

header("Location: index.php");
exit;