<?php
require __DIR__ . '/auth.php';
if (!logged_in()) { http_response_code(403); exit; }
$name = is_string($_GET['f'] ?? null) ? basename($_GET['f']) : '';
$types = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
$ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
$path = __DIR__ . '/private/photos/' . $name;
if (!isset($types[$ext]) || !is_file($path)) { http_response_code(404); exit; }
header('Content-Type: ' . $types[$ext]);
readfile($path);
