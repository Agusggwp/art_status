<?php
include 'db.php';
include 'auth.php';

$url = trim($_POST['url']);

if (!filter_var($url, FILTER_VALIDATE_URL)) {
    die("URL tidak valid.");
}

$stmt = $conn->prepare("INSERT INTO websites (url, status, response_time, last_checked) VALUES (?, 'Unknown', 0, NOW())");
$stmt->bind_param("s", $url);
$stmt->execute();

header("Location: index.php");
exit();