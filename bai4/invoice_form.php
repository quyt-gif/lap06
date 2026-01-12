<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Tạo hóa đơn</title>
<style>
body{font-family:Arial;background:#f4f6f8}
.form{width:700px;margin:30px auto;background:#fff;padding:20px;border-radius:8px}
h2{text-align:center}
table{width:100%;border-collapse:collapse}
td,th{padding:6px}
input{width:100%;padding:6px}
button{padding:10px 20px;background:#27ae60;color:white;border:0}
</style>
</head>
<body>

<div class="form">
<h2>🧾 Hóa đơn bán hàng</h2>

<form method="post" action="invoice_result.php">

<h3>Thông tin khách hàng</h3>
Họ tên: <input name="name"><br>
Email: <input name="email"><br>
SĐT*: <input name="phone" required><br>

<h3>Danh sách hàng hóa</h3>
<table border="1">
<tr><th>Tên hàng</th><th>Số lượng</th><th>Đơn giá</th></tr>
<?php for($i=0;$i<3;$i++): ?>
<tr>
<td><input name="item_name[]"></td>
<td><input type="number" name="qty[]" min="0"></td>
<td><input type="number" name="price[]" min="0"></td>
</tr>
<?php endfor; ?>
</table>

<br>
Giảm giá (%): <input type="number" name="discount" value="0" min="0" max="30"><br>
VAT (%): <input type="number" name="vat" value="0" min="0" max="15"><br>

<h3>Thanh toán</h3>
<label><input type="radio" name="payment" value="Tiền mặt" checked> Tiền mặt</label>
<label><input type="radio" name="payment" value="Chuyển khoản"> Chuyển khoản</label>
<br><br>

<button type="submit">Tạo hóa đơn</button>
</form>
</div>

</body>
</html>
