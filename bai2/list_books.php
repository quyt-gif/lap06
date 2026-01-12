<?php
$books = json_decode(file_get_contents("../data/books.json"), true);
function e($s){return htmlspecialchars($s);}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Danh sách sách</title>
<style>
table{border-collapse:collapse;width:90%;margin:auto}
th,td{border:1px solid #ccc;padding:8px}
th{background:#2c3e50;color:white}
</style>
</head>
<body>
<h2 style="text-align:center">📚 Danh sách sách</h2>
<table>
<tr>
<th>Mã</th><th>Tên</th><th>Tác giả</th>
<th>Năm</th><th>Thể loại</th><th>Số lượng</th>
</tr>
<?php foreach($books as $b): ?>
<tr>
<td><?=e($b['id'])?></td>
<td><?=e($b['title'])?></td>
<td><?=e($b['author'])?></td>
<td><?=$b['year']?></td>
<td><?=$b['category']?></td>
<td><?=$b['quantity']?></td>
</tr>
<?php endforeach ?>
</table>
</body>
</html>
