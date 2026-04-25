<?php
require_once 'auth.php';

function getPosts() {
    $ch = curl_init(WP_BASE_URL . '/posts');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    return json_decode(curl_exec($ch), true);
}

function getPost($id) {
    $ch = curl_init(WP_BASE_URL . "/posts/$id");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    return json_decode(curl_exec($ch), true);
}

function getCategories() {
    $ch = curl_init(WP_BASE_URL . '/categories');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    return json_decode(curl_exec($ch), true);
}

function createPost($title, $content, $category, $status, $imageId = null) {

    $token = getToken();

    $data = [
        'title' => $title,
        'content' => $content,
        'status' => $status,
        'categories' => [(int)$category]
    ];

    if ($imageId) {
        $data['featured_media'] = $imageId;
    }

    $ch = curl_init(WP_BASE_URL . '/posts');

    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $token,
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    return json_decode(curl_exec($ch), true);
}

function updatePost($id, $title, $content, $category, $status) {

    $token = getToken();

    $data = [
        'title' => $title,
        'content' => $content,
        'status' => $status,
        'categories' => [(int)$category]
    ];

    $ch = curl_init(WP_BASE_URL . "/posts/$id");

    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $token,
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    return json_decode(curl_exec($ch), true);
}

function deletePost($id) {
    $token = getToken();

    $ch = curl_init(WP_BASE_URL . "/posts/$id");

    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $token
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    return curl_exec($ch);
}

function uploadImage($filePath) {
    $token = getToken();

    $file = file_get_contents($filePath);

    $ch = curl_init(WP_BASE_URL . '/media');

    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $token,
        'Content-Disposition: attachment; filename="' . basename($filePath) . '"'
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $file);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = json_decode(curl_exec($ch), true);

    return $response['id'] ?? null;
}