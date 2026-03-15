<!DOCTYPE html>
<html>
<head>

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.css">

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.js"></script>

</head>

<body class="bg-slate-900 text-white p-8">

<h1 class="text-2xl mb-6">จัดการอุปกรณ์กีฬา</h1>

<button id="addBtn" class="bg-green-500 px-4 py-2 rounded mb-4">
เพิ่มอุปกรณ์
</button>

<table class="w-full bg-slate-800">

<thead>
<tr class="bg-slate-700">
<th class="p-3">ID</th>
<th class="p-3">ชื่อ</th>
<th class="p-3">หมวดหมู่</th>
<th class="p-3">จำนวน</th>
<th class="p-3">จัดการ</th>
</tr>
</thead>

<tbody id="table"></tbody>

</table>

<script>

function load(){

$.get("../api/equipment/list.php",function(data){

let html="";

data.forEach(r=>{

html+=`
<tr>

<td class="p-3">${r.id}</td>
<td class="p-3">${r.name}</td>
<td class="p-3">${r.category}</td>
<td class="p-3">${r.quantity}</td>

<td class="p-3">

<button onclick="del(${r.id})"
class="bg-red-500 px-2 py-1 rounded">ลบ</button>

</td>

</tr>
`;

});

$("#table").html(html);

},"json");

}

load();


$("#addBtn").click(()=>{

$.confirm({

title:"เพิ่มอุปกรณ์",

content:`
<input id="name" placeholder="ชื่อ" class="border p-2 w-full mb-2">
<input id="category" placeholder="หมวดหมู่" class="border p-2 w-full mb-2">
<input id="qty" type="number" placeholder="จำนวน" class="border p-2 w-full">
`,

buttons:{

save:{
btnClass:"btn-green",
action:function(){

$.post("../api/equipment/create.php",{

name:$("#name").val(),
category:$("#category").val(),
quantity:$("#qty").val()

},function(){

load();

});

}

}

}

});

});


function del(id){

$.confirm({

title:"ลบข้อมูล",

content:"ต้องการลบหรือไม่",

buttons:{

yes:{
btnClass:"btn-red",
action:function(){

$.post("../api/equipment/delete.php",{id:id},function(){

load();

});

}

}

}

});

}

</script>

</body>
</html>