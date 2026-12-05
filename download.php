<?php
// Serves the CENTRIX Android app directly from this website (no Google Drive).
// To update the app: replace downloads/CENTRIX.apk and push to GitHub.

$apkPath = __DIR__ . '/downloads/CENTRIX.apk';

if (!is_file($apkPath)) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'The CENTRIX app file is not available right now. Please try again later.';
    exit;
}

// Make sure nothing else is sent before the file bytes.
while (ob_get_level() > 0) {
    ob_end_clean();
}

header('Content-Type: application/vnd.android.package-archive');
header('Content-Disposition: attachment; filename="CENTRIX.apk"');
header('Content-Length: ' . filesize($apkPath));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-cache, must-revalidate');

readfile($apkPath);
exit;
