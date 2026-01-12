<?php
function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// Lấy dữ liệu từ form
$data = [
    'name'    => $_GET['name'] ?? '',
    'email'   => $_GET['email'] ?? '',
    'phone'   => $_GET['phone'] ?? '',
    'dob'     => $_GET['dob'] ?? '',
    'gender'  => $_GET['gender'] ?? '',
    'address' => $_GET['address'] ?? ''
];

// File CSV
$file = __DIR__ . '/../data/members.csv';

// Đếm số dòng để sinh mã thành viên
$lines = file_exists($file) ? file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];
$memberId = 'TV' . str_pad(count($lines) + 1, 3, '0', STR_PAD_LEFT);

// Ghi vào CSV
$fp = fopen($file, 'a');
fputcsv($fp, [
    $memberId,
    $data['name'],
    $data['email'],
    $data['phone'],
    $data['dob'],
    $data['gender'],
    $data['address']
]);
fclose($fp);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Kết quả đăng ký</title>
<style>
body { font-family: Arial; background: #eef2f3; }
.container {
    width: 520px;
    margin: 40px auto;
    background: white;
    padding: 25px;
    border-radius: 8px;
}
h2 { text-align: center; color: green; }
p { margin: 8px 0; }
.code {
    background: #27ae60;
    color: white;
    padding: 10px;
    text-align: center;
    font-size: 20px;
    border-radius: 6px;
}
</style>
</head>
<body>

<div class="container">
<h2>🎉 Đăng ký thành công</h2>

<div class="code">
Mã thành viên của bạn: <b><?= $memberId ?></b>
</div>

<p><b>Họ tên:</b> <?= e($data['name']) ?></p>
<p><b>Email:</b> <?= e($data['email']) ?></p>
<p><b>SĐT:</b> <?= e($data['phone']) ?></p>
<p><b>Ngày sinh:</b> <?= e($data['dob']) ?></p>
<p><b>Giới tính:</b> <?= e($data['gender']) ?></p>
<p><b>Địa chỉ:</b> <?= e($data['address']) ?></p>

<p style="color:red">
⚠️ Hãy ghi nhớ <b>mã thành viên</b> để mượn/trả sách
</p>

<a href="register_member.php">⬅ Quay lại đăng ký</a>
</div>

</body>
</html>
