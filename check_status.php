<?php
include 'db.php';

function getStatus($url) {
    $start = microtime(true);
    $headers = @get_headers($url);
    $time = round((microtime(true) - $start) * 1000);

    if ($headers && strpos($headers[0], '200') !== false) {
        return ['status' => 'Online', 'response_time' => $time];
    }
    return ['status' => 'Down', 'response_time' => $time];
}

$result = $conn->query("SELECT * FROM websites");
while ($row = $result->fetch_assoc()) {
    $id = $row['id'];
    $check = getStatus($row['url']);
    $status = $check['status'];
    $response = $check['response_time'];

    $stmt = $conn->prepare("UPDATE websites SET status=?, response_time=?, last_checked=NOW() WHERE id=?");
    $stmt->bind_param("sii", $status, $response, $id);
    $stmt->execute();
}

echo "Status website diperbarui.";