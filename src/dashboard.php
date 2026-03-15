<?php
require_once "config/db.php";

$stmt = $pdo->query("SELECT * FROM equipments ORDER BY id DESC");
$equipments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Dashboard | ระบบยืมอุปกรณ์กีฬา</title>

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.js"></script>

</head>

<body class="bg-gray-100">

<div class="max-w-6xl mx-auto mt-10">

<h1 class="text-3xl font-bold mb-6">
ระบบจัดการอุปกรณ์กีฬา
</h1>

<button id="addBtn"
class="bg-green-600 text-white px-4 py-2 rounded mb-4">
เพิ่มอุปกรณ์ใหม่
</button>

<table class="w-full bg-white shadow rounded">

<thead class="bg-gray-200">

<tr>
<th class="p-3">ID</th>
<th class="p-3">ชื่ออุปกรณ์</th>
<th class="p-3">หมวดหมู่</th>
<th class="p-3">จำนวน</th>
<th class="p-3">คงเหลือ</th>
<th class="p-3">จัดการ</th>
</tr>

</thead>

<tbody>

<?php foreach($equipments as $row): ?>

<tr class="border-b">

<td class="p-3"><?= (int)$row['id'] ?></td>
<td class="p-3"><?= htmlspecialchars($row['name'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
<td class="p-3"><?= htmlspecialchars($row['category'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
<td class="p-3"><?= (int)$row['quantity'] ?></td>
<td class="p-3"><?= (int)$row['available'] ?></td>

<td class="p-3 space-x-2">

<button
class="editBtn bg-blue-500 text-white px-3 py-1 rounded"
data-id="<?= (int)$row['id'] ?>"
data-name="<?= htmlspecialchars($row['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
data-category="<?= htmlspecialchars($row['category'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
data-quantity="<?= (int)$row['quantity'] ?>"
data-available="<?= (int)$row['available'] ?>">
แก้ไข
</button>

<button
class="deleteBtn bg-red-500 text-white px-3 py-1 rounded"
data-id="<?= (int)$row['id'] ?>">
ลบ
</button>

</td>

</tr>

<?php endforeach; ?>

</tbody>
</table>

</div>

<script>

// เพิ่มอุปกรณ์
$('#addBtn').click(function(){

$.confirm({

title:'เพิ่มอุปกรณ์',

content:`
<form id="addForm">

<input type="text" name="name" placeholder="ชื่ออุปกรณ์" class="w-full border p-2 mb-2">

<input type="text" name="category" placeholder="หมวดหมู่" class="w-full border p-2 mb-2">

<input type="number" name="quantity" placeholder="จำนวน" class="w-full border p-2">

</form>
`,

buttons:{

save:{
text:'บันทึก',

action:function(){

$.post('../api/create.php',
$('#addForm').serialize(),
function(){
location.reload();
});

}
},

cancel:function(){}

}

});

});


// ลบอุปกรณ์
// แก้ไขอุปกรณ์
$('.editBtn').click(function(){

let btn = $(this);

let id = btn.data('id');
let name = btn.data('name');
let category = btn.data('category');
let quantity = btn.data('quantity');
let available = btn.data('available');

$.confirm({

title:'แก้ไขอุปกรณ์',

content:`
<form id="editForm">

<input type="hidden" name="id">

<input type="text" name="name" placeholder="ชื่ออุปกรณ์" class="w-full border p-2 mb-2">

<input type="text" name="category" placeholder="หมวดหมู่" class="w-full border p-2 mb-2">

<input type="number" name="quantity" placeholder="จำนวน" class="w-full border p-2 mb-2">

<input type="number" name="available" placeholder="คงเหลือ" class="w-full border p-2">

</form>
`,

onContentReady:function(){

let form = this.$content.find('#editForm');
form.find('[name="id"]').val(id);
form.find('[name="name"]').val(name);
form.find('[name="category"]').val(category);
form.find('[name="quantity"]').val(quantity);
form.find('[name="available"]').val(available);

},

buttons:{

save:{
text:'บันทึก',
action:function(){

$.post('../api/update.php',
this.$content.find('#editForm').serialize(),
function(){
location.reload();
});

}
},

cancel:function(){}

}

});

});


$('.deleteBtn').click(function(){

let id = $(this).data('id');

$.confirm({

title:'ยืนยันการลบ',

content:'ต้องการลบอุปกรณ์นี้หรือไม่',

buttons:{

confirm:{

text:'ลบ',

btnClass:'btn-red',

action:function(){

$.post('../api/delete.php',{id:id},function(){

location.reload();

});

}

},

cancel:function(){}

}

});

});

</script>

</body>
</html>
