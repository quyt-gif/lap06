<?php
$errors = [];
$data = [
    'name' => '',
    'email' => '',
    'phone' => '',
    'dob' => '',
    'gender' => '',
    'address' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $key => $value) {
        $data[$key] = trim($_POST[$key] ?? '');
    }

    // Validate required
    if ($data['name'] === '') $errors[] = "Họ tên không được để trống";
    if ($data['email'] === '') $errors[] = "Email không được để trống";
    if ($data['phone'] === '') $errors[] = "Số điện thoại không được để trống";
    if ($data['dob'] === '') $errors[] = "Ngày sinh không được để trống";

    // Email format
    if ($data['email'] && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email không đúng định dạng";
    }

    // Phone number
    if ($data['phone'] && (!ctype_digit($data['phone']) || strlen($data['phone']) < 9 || strlen($data['phone']) > 11)) {
        $errors[] = "Số điện thoại phải là số và dài 9–11 ký tự";
    }

    // Nếu hợp lệ → chuyển sang trang kết quả
    if (empty($errors)) {
        header("Location: member_result.php?" . http_build_query($data));
        exit;
    }
}

function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Đăng ký thẻ thư viện</title>
<style>
body { font-family: Arial; background: #f4f6f8; }
.container {
    width: 520px; margin: 40px auto; background: #fff;
    padding: 25px; border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0,0,0,.1);
}
h2 { text-align: center; color: #2c3e50; }
label { display: block; margin-top: 12px; font-weight: bold; }
input, textarea, button {
    width: 100%; padding: 8px; margin-top: 5px;
}
.gender { display: flex; gap: 15px; margin-top: 5px; }
.error {
    background: #ffecec; color: #c0392b;
    padding: 10px; border-radius: 5px;
}
button { margin-top: 15px; cursor: pointer; }
.submit { background: #3498db; color: white; border: none; }
.reset { background: #95a5a6; color: white; border: none; }
</style>
</head>
<body>

<div class="container">
<h2>Đăng ký thẻ thư viện</h2>

<?php if ($errors): ?>
<div class="error">
<ul>
<?php foreach ($errors as $e): ?>
<li><?= e($e) ?></li>
<?php endforeach; ?>
</ul>
</div>
<?php endif; ?>

<form method="post">
<label>Họ tên *</label>
<input type="text" name="name" value="<?= e($data['name']) ?>">

<label>Email *</label>
<input type="email" name="email" value="<?= e($data['email']) ?>">

<label>Số điện thoại *</label>
<input type="text" name="phone" value="<?= e($data['phone']) ?>">

<label>Ngày sinh *</label>
<input type="date" name="dob" value="<?= e($data['dob']) ?>">

<label>Giới tính</label>
<div class="gender">
<label><input type="radio" name="gender" value="Nam" <?= $data['gender']=='Nam'?'checked':'' ?>> Nam</label>
<label><input type="radio" name="gender" value="Nữ" <?= $data['gender']=='Nữ'?'checked':'' ?>> Nữ</label>
<label><input type="radio" name="gender" value="Khác" <?= $data['gender']=='Khác'?'checked':'' ?>> Khác</label>
</div>

<label>Địa chỉ</label>
<textarea name="address"><?= e($data['address']) ?></textarea>

<button class="submit" type="submit">Đăng ký</button>
<button class="reset" type="reset">Nhập lại</button>
</form>
</div>
</body>
</html>
