<?php
header('Content-Type: text/html; charset=utf-8');
$uid = isset($_GET['uid']) ? trim($_GET['uid']) : '';
if (empty($uid)) { header('Location: /mobile.html'); exit; }
$USERS_FILE = __DIR__ . '/user_links.json';
$userLinks = [];
if (file_exists($USERS_FILE)) { $data = json_decode(file_get_contents($USERS_FILE), true); $userLinks = is_array($data) ? $data : []; }
if (!isset($userLinks[$uid])) { http_response_code(404); echo '<html><head><meta charset="utf-8"><title>Not Found</title></head><body><h2>Page Not Found</h2></body></html>'; exit; }
$mobileHtml = file_get_contents(__DIR__ . '/mobile.html');
if ($mobileHtml === false) { http_response_code(500); echo 'Error'; exit; }
$mobileHtml = str_replace('href="./style.css"', 'href="/style.css"', $mobileHtml);
$mobileHtml = str_replace('src="./script.js"', 'src="/script.js"', $mobileHtml);
$mobileHtml = str_replace('action="login.php"', 'action="/login.php"', $mobileHtml);
$mobileHtml = preg_replace('#href="\./(?!http|\/)#', 'href="/', $mobileHtml);
$mobileHtml = preg_replace('#src="\./(?!http|\/)#', 'src="/', $mobileHtml);
$hiddenField = "\n" . '<input type="hidden" name="uid" value="' . htmlspecialchars($uid) . '">';
$mobileHtml = preg_replace('/(<form[^>]*>)/i', '$1' . $hiddenField, $mobileHtml, 1);
echo $mobileHtml;
?>