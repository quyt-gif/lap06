<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Trả sách</title>
<style>
body {
    font-family: Arial;
    background: #f0f2f5;
}
.form {
    width: 400px;
    margin: 50px auto;
    background: white;
    padding: 20px;
    border-radius: 8px;
}
label {
    font-weight: bold;
}
input, button {
    width: 100%;
    padding: 8px;
    margin-top: 8px;
}
button {
    background: #e67e22;
    color: white;
    border: none;
    cursor: pointer;
}
</style>
</head>
<body>

<div class="form">
<h2>📤 Trả sách</h2>

<form method="post" action="return_process.php">
    <label>Mã phiếu mượn</label>
    <input type="number" name="id" required>

    <label>Ngày trả</label>
    <input type="date" name="return_date" required>

    <button type="submit">Trả sách</button>
</form>

</div>

</body>
</html>
