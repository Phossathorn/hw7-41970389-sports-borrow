<?php

require_once "../config/db.php";

header('Content-Type: application/json');

$stmt = $conn->query("SELECT * FROM equipments ORDER BY id DESC");
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
