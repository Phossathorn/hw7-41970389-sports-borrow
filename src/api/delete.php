<?php

require_once "../config/db.php";

header('Content-Type: application/json');

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'invalid_id']);
    exit;
}

$stmt = $conn->prepare("DELETE FROM equipments WHERE id = ?");
$stmt->execute([$id]);

echo json_encode(['success' => true]);
