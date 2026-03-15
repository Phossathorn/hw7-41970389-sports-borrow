<?php

require_once "../config/db.php";

$conn->prepare("
UPDATE borrow_records
SET status='returned'
WHERE id=?
")->execute([$_POST['id']]);


$conn->prepare("
UPDATE equipments
SET available = available + 1
WHERE id=?
")->execute([$_POST['equipment_id']]);
