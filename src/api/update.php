<?php
require_once "../config/db.php";

header('Content-Type: application/json');

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$name = trim($_POST['name'] ?? '');
$category = trim($_POST['category'] ?? '');
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;
$available = $_POST['available'] ?? '';

if ($id <= 0 || $name === '') {
    http_response_code(400);
    echo json_encode(['error' => 'invalid_input']);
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
    UPDATE equipments
    SET name = ?, category = ?, quantity = ?, available = ?
    WHERE id = ?
");
$stmt->execute([$name, $category, $quantity, $available, $id]);

echo json_encode(['success' => true]);
