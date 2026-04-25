<?php
session_start();
require_once __DIR__ . '/../config/config.php';

function getToken() {

    if (isset($_SESSION['token'])) {
        return $_SESSION['token'];
    }

    $data = [
        'username' => WP_USERNAME,
        'password' => WP_PASSWORD
    ];

    $ch = curl_init(WP_AUTH_URL);

    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json'
    ]);

    $response = curl_exec($ch);
    $result = json_decode($response, true);

    $_SESSION['token'] = $result['token'] ?? null;

    return $_SESSION['token'];
}