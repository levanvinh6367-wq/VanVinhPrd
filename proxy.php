<?php
/**
 * proxy.php — chỉ dùng khi API chặn CORS (trình duyệt báo "Failed to fetch")
 *
 * Cách dùng:
 *   1. Upload file này lên cùng host với trang robot (host có PHP), ví dụ /proxy.php
 *   2. Mở robot-hub-api.html, tìm khối CONFIG, sửa thành:
 *        MD5_URL: "proxy.php?url=" + encodeURIComponent("http://levanvinhprdapitool.site.je/api.php?id=lc79-md5")
 *      ...nhưng nhanh hơn là sửa 2 dòng URL thành:
 *        MD5_URL: "proxy.php?url=http%3A%2F%2Flevanvinhprdapitool.site.je%2Fapi.php%3Fid%3Dlc79-md5",
 *        HU_URL:  "proxy.php?url=http%3A%2F%2Flevanvinhprdapitool.site.je%2Fapi.php%3Fid%3Dlc79-tx",
 *   3. Trong CONFIG.PROXIES chỉ để lại  u => u  (bỏ các proxy bên ngoài)
 *
 * Nếu không có host PHP thì cứ dùng html như cũ, nó đã tự thử proxy sẵn.
 */

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$url = isset($_GET['url']) ? $_GET['url'] : '';
if ($url === '') {
    http_response_code(400);
    echo json_encode(array('error' => 'missing url'));
    exit;
}

// Chỉ cho phép gọi đúng host của API, tránh bị dùng làm proxy mở
$allowedHosts = array('levanvinhprdapitool.site.je');
$parts = parse_url($url);
$host = isset($parts['host']) ? strtolower($parts['host']) : '';
if (!in_array($host, $allowedHosts, true) || strtolower($parts['scheme']) !== 'http') {
    http_response_code(403);
    echo json_encode(array('error' => 'host not allowed'));
    exit;
}

$body = false;

if (function_exists('curl_init')) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Linux; Android 10) AppleWebKit/537.36 Chrome/120 Mobile Safari/537.36');
    $body = curl_exec($ch);
    curl_close($ch);
} else {
    $ctx = stream_context_create(array('http' => array('timeout' => 10, 'user_agent' => 'Mozilla/5.0')));
    $body = @file_get_contents($url, false, $ctx);
}

if ($body === false || $body === '') {
    http_response_code(502);
    echo json_encode(array('error' => 'upstream failed'));
    exit;
}

echo $body;
