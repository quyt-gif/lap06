<?php
$errors = [];
$data = [
    'id'=>'','title'=>'','author'=>'',
    'year'=>'','category'=>'','quantity'=>''
];

$categories = ['Giáo trình','Kỹ năng','Văn học','Khoa học','Khác'];
$yearNow = date('Y');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $k=>$v) $data[$k] = trim($_POST[$k] ?? '');

    if ($data['id']==='') $errors['id']="Mã sách bắt buộc";
    if ($data['title']==='') $errors['title']="Tên sách bắt buộc";
    if ($data['author']==='') $errors['author']="Tác giả bắt buộc";

    if (!is_numeric($data['year']) || $data['year']<1900 || $data['year']>$yearNow)
        $errors['year']="Năm xuất bản không hợp lệ";

    if (!is_numeric($data['quantity']) || $data['quantity']<0)
        $errors['quantity']="Số lượng phải ≥ 0";

    $file = "../data/books.json";
    $books = json_decode(file_get_contents($file), true);

    foreach ($books as $b) {
        if ($b['id'] === $data['id']) {
            $errors['id'] = "Mã sách đã tồn tại";
            break;
        }
    }

    if (!$errors) {
        $books[] = $data;
        file_put_contents($file, json_encode($books, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
        header("Location: list_books.php");
        exit;
    }
}

function e($s){return htmlspecialchars($s);}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Thêm sách</title>
<style>
body{font-family:Arial;background:#f5f6fa}
.form{width:520px;margin:30px auto;background:#fff;padding:20px;border-radius:8px}
label{font-weight:bold}
input,select{width:100%;padding:8px;margin:5px 0}
.err{color:red;font-size:14px}
button{padding:10px;width:100%;background:#27ae60;color:white;border:0}
</style>
</head>
<body>
<div class="form">
<h2>➕ Thêm sách</h2>
<form method="post">
<label>Mã sách</label>
<input name="id" value="<?=e($data['id'])?>"><div class="err"><?=$errors['id']??''?></div>

<label>Tên sách</label>
<input name="title" value="<?=e($data['title'])?>"><div class="err"><?=$errors['title']??''?></div>

<label>Tác giả</label>
<input name="author" value="<?=e($data['author'])?>"><div class="err"><?=$errors['author']??''?></div>

<label>Năm XB</label>
<input type="number" name="year" value="<?=e($data['year'])?>"><div class="err"><?=$errors['year']??''?></div>

<label>Thể loại</label>
<select name="category">
<?php foreach($categories as $c): ?>
<option <?=$data['category']==$c?'selected':''?>><?=$c?></option>
<?php endforeach ?>
</select>

<label>Số lượng</label>
<input type="number" name="quantity" value="<?=e($data['quantity'])?>">
<div class="err"><?=$errors['quantity']??''?></div>

<button>Thêm sách</button>
</form>
</div>
</body>
</html>
