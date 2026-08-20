<?php
// router.php

$path = $_SERVER["DOCUMENT_ROOT"] . $_SERVER["SCRIPT_NAME"];
$request_uri = $_SERVER["REQUEST_URI"];

// Handle trailing slash redirects like Apache
if (is_dir($path) && substr($request_uri, -1) !== '/') {
    header("Location: " . $request_uri . "/", true, 301);
    exit;
}

if (is_dir($path)) {
    $index_html = $path . '/index.html';
    $index_htm = $path . '/index.htm';
    if (file_exists($index_html)) {
        $path = $index_html;
    } elseif (file_exists($index_htm)) {
        $path = $index_htm;
    } else {
        // Let the built-in server handle directory listings if needed
        return false;
    }
}

// Get content type
$mime_types = [
    'html' => 'text/html', 'htm' => 'text/html', 'css' => 'text/css',
    'js' => 'application/javascript', 'json' => 'application/json',
    'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg',
    'gif' => 'image/gif', 'svg' => 'image/svg+xml', 'xml' => 'application/xml',
    'txt' => 'text/plain', 'pdf' => 'application/pdf', 'zip' => 'application/zip',
    'gz' => 'application/gzip', 'mp4' => 'video/mp4', 'webm' => 'video/webm'
];

$ext = pathinfo($path, PATHINFO_EXTENSION);
$ctype = isset($mime_types[strtolower($ext)]) ? $mime_types[strtolower($ext)] : 'application/octet-stream';

// Check for gzip
$gzip_path = $path . '.gz';
$serve_gzip = false;

$accept_encoding = isset($_SERVER['HTTP_ACCEPT_ENCODING']) ? $_SERVER['HTTP_ACCEPT_ENCODING'] : '';

if (file_exists($gzip_path) && strpos($accept_encoding, 'gzip') !== false) {
    $serve_gzip = true;
}

if (!file_exists($path) && !$serve_gzip) {
    return false; // Let built-in server handle 404
}

// Open file
$target_file = $serve_gzip ? $gzip_path : $path;

if (!file_exists($target_file)) {
    return false;
}

// Send headers
header("Cache-Control: public, max-age=31536000");
header("Content-Type: " . $ctype);
header("Content-Length: " . filesize($target_file));
header("Last-Modified: " . gmdate("D, d M Y H:i:s", filemtime($target_file)) . " GMT");

if ($serve_gzip) {
    header("Content-Encoding: gzip");
}

readfile($target_file);
?>
