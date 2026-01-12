<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Mượn sách</title></head>
<body>
<h2>Mượn sách</h2>
<form method="post" action="borrow_process.php">
Mã TV: <input name="member"><br>
Mã sách: <input name="book"><br>
Ngày mượn: <input type="date" name="date"><br>
Số ngày: <input type="number" name="days" min="1" max="30"><br>
<button>Mượn</button>
</form>
</body></html>
