<?php

$baseUrl = 'https://odmrwqsixtqedqnwbhfh.supabase.co/storage/v1/object/public/WEBSITE%20ASSETS/';

// Get the requested path
$path = $_GET['path'] ?? '';

// Validate path
if (
    empty($path) ||
    str_contains($path, '..') ||
    str_contains($path, '\\') ||
    !preg_match('/^[a-zA-Z0-9_.\/-]+$/', $path)
) {
    http_response_code(400);
    exit('Invalid image path');
}

// Allow image extensions only
if (!preg_match('/\.(jpg|jpeg|png|webp|gif)$/i', $path)) {
    http_response_code(400);
    exit('Invalid image format');
}

// Build Supabase URL
$segments = explode('/', $path);
$encodedPath = implode('/', array_map('rawurlencode', $segments));

$url = $baseUrl . $encodedPath;

// Fetch image
$context = stream_context_create([
    'http' => [
        'timeout' => 15,
        'follow_location' => 0
    ]
]);

$data = @file_get_contents($url, false, $context);

if ($data === false) {
    http_response_code(404);
    exit('Image not found');
}

// Detect image MIME type
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->buffer($data);

if (!in_array($mime, [
    'image/jpeg',
    'image/png',
    'image/webp',
    'image/gif'
], true)) {
    http_response_code(415);
    exit('Unsupported image');
}

header('Content-Type: ' . $mime);
header('Cache-Control: public, max-age=86400');

echo $data;
