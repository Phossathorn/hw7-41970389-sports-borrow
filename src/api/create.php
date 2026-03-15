<?php
require_once "../config/db.php";

header('Content-Type: application/json');

$name = trim($_POST['name'] ?? '');
$category = trim($_POST['category'] ?? '');
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;
$available = $_POST['available'] ?? '';

if ($name === '') {
    http_response_code(400);
    echo json_encode(['error' => 'name_required']);
    exit;
}

if ($quantity < 0) {
    $quantity = 0;
}

if ($available === '' || $available === null) {
    $available = $quantity;
} else {
    $available = (int)$available;
}

if ($available < 0) {
    $available = 0;
}
if ($available > $quantity) {
    $available = $quantity;
}

$stmt = $conn->prepare("
    INSERT INTO equipments (name, category, quantity, available)
    VALUES (?, ?, ?, ?)
");
$stmt->execute([$name, $category, $quantity, $available]);

echo json_encode(['success' => true, 'id' => $conn->lastInsertId()]);
