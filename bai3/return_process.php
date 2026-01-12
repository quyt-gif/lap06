<?php
$id = $_POST['id'] ?? '';
$returnDate = $_POST['return_date'] ?? '';

if ($id === '' || $returnDate === '') {
    die("❌ Thiếu dữ liệu trả sách");
}

$borrowFile = "../data/borrows.json";
$bookFile   = "../data/books.json";

$borrows = json_decode(file_get_contents($borrowFile), true);
$books   = json_decode(file_get_contents($bookFile), true);

$found = false;

foreach ($borrows as &$br) {
    if ($br['id'] == $id && $br['status'] === "Đang mượn") {
        $br['status'] = "Đã trả";
        $br['return_date'] = $returnDate;

        // tăng lại số lượng sách
        foreach ($books as &$b) {
            if ($b['id'] === $br['book']) {
                $b['quantity']++;
                break;
            }
        }

        $found = true;
        $result = $br;
        break;
    }
}

if (!$found) {
    die("❌ Phiếu không tồn tại hoặc đã trả");
}

file_put_contents($borrowFile, json_encode($borrows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
file_put_contents($bookFile, json_encode($books, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Trả sách thành công</title>
</head>
<body>
<h2>✅ Trả sách thành công</h2>
<p><b>Mã phiếu:</b> <?= $result['id'] ?></p>
<p><b>Mã TV:</b> <?= $result['member'] ?></p>
<p><b>Mã sách:</b> <?= $result['book'] ?></p>
<p><b>Ngày mượn:</b> <?= $result['borrow_date'] ?></p>
<p><b>Ngày trả:</b> <?= $returnDate ?></p>
<p><b>Trạng thái:</b> <?= $result['status'] ?></p>

<a href="return_form.php">⬅ Trả tiếp</a>
</body>
</html>
