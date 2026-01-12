<?php
/* ===== HÀM ESCAPE CHỐNG XSS ===== */
function e($s){
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

/* ===== LẤY DỮ LIỆU GET ===== */
$kw        = trim($_GET['kw'] ?? '');
$category  = $_GET['category'] ?? 'all';
$yearFrom  = $_GET['year_from'] ?? '';
$yearTo    = $_GET['year_to'] ?? '';

/* ===== ĐỌC FILE JSON AN TOÀN ===== */
$bookFile = __DIR__ . '/../data/books.json';
$books = [];

if (file_exists($bookFile)) {
    $json = file_get_contents($bookFile);
    $books = json_decode($json, true);
    if (!is_array($books)) {
        $books = [];
    }
}

/* ===== FILTER DỮ LIỆU ===== */
$result = [];

foreach ($books as $b) {
    // Từ khóa (tên sách)
    if ($kw && stripos($b['title'], $kw) === false) continue;

    // Thể loại
    if ($category !== 'all' && $b['category'] !== $category) continue;

    // Năm từ
    if ($yearFrom !== '' && $b['year'] < $yearFrom) continue;

    // Năm đến
    if ($yearTo !== '' && $b['year'] > $yearTo) continue;

    $result[] = $b;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Tìm kiếm sách</title>
<style>
body{
    font-family: Arial;
    background:#f4f6f8;
}
.container{
    width:90%;
    margin:30px auto;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,.1);
}
h2{
    text-align:center;
    color:#2c3e50;
}
form{
    display:grid;
    grid-template-columns: repeat(5, 1fr);
    gap:10px;
    margin-bottom:20px;
}
input, select, button{
    padding:8px;
    border-radius:5px;
    border:1px solid #ccc;
}
button{
    background:#3498db;
    color:white;
    border:none;
    cursor:pointer;
}
button:hover{
    background:#2980b9;
}
table{
    width:100%;
    border-collapse:collapse;
}
th, td{
    padding:10px;
    border:1px solid #ddd;
    text-align:center;
}
th{
    background:#34495e;
    color:white;
}
.no-result{
    text-align:center;
    color:red;
    font-size:18px;
}
.count{
    margin-bottom:10px;
    font-style:italic;
}
</style>
</head>
<body>

<div class="container">
<h2>🔍 Tìm kiếm & lọc sách</h2>

<form method="get">
    <input type="text" name="kw" placeholder="🔎 Tên sách"
           value="<?= e($kw) ?>">

    <select name="category">
        <option value="all">Tất cả thể loại</option>
        <option <?= $category=='Giáo trình'?'selected':'' ?>>Giáo trình</option>
        <option <?= $category=='Kỹ năng'?'selected':'' ?>>Kỹ năng</option>
        <option <?= $category=='Văn học'?'selected':'' ?>>Văn học</option>
        <option <?= $category=='Khoa học'?'selected':'' ?>>Khoa học</option>
        <option <?= $category=='Khác'?'selected':'' ?>>Khác</option>
    </select>

    <input type="number" name="year_from" placeholder="Năm từ"
           value="<?= e($yearFrom) ?>">

    <input type="number" name="year_to" placeholder="Năm đến"
           value="<?= e($yearTo) ?>">

    <button type="submit">Tìm kiếm</button>
</form>

<?php if ($result): ?>
<div class="count">
    👉 Tìm thấy <b><?= count($result) ?></b> kết quả
</div>

<table>
<tr>
    <th>Mã</th>
    <th>Tên sách</th>
    <th>Tác giả</th>
    <th>Năm XB</th>
    <th>Thể loại</th>
    <th>Số lượng</th>
</tr>

<?php foreach ($result as $b): ?>
<tr>
    <td><?= e($b['id']) ?></td>
    <td><?= e($b['title']) ?></td>
    <td><?= e($b['author']) ?></td>
    <td><?= e($b['year']) ?></td>
    <td><?= e($b['category']) ?></td>
    <td><?= e($b['quantity']) ?></td>
</tr>
<?php endforeach; ?>
</table>

<?php else: ?>
<p class="no-result">❌ Không tìm thấy kết quả phù hợp</p>
<?php endif; ?>

</div>

</body>
</html>
