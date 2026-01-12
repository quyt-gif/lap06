<?php
$member = trim($_POST['member'] ?? '');
$bookId = trim($_POST['book'] ?? '');
$days   = (int)($_POST['days'] ?? 0);
$date   = $_POST['date'] ?? '';

if ($member === '' || $bookId === '' || $days <= 0 || !$date) {
    die("❌ Thiếu dữ liệu mượn sách");
}

/* ===== KIỂM TRA MÃ THÀNH VIÊN ===== */
$memberFile = "../data/members.csv";
$foundMember = false;

if (file_exists($memberFile)) {
    $lines = file($memberFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $cols = str_getcsv($line);
        if ($cols[0] === $member) {
            $foundMember = true;
            break;
        }
    }
}

if (!$foundMember) {
    die("❌ Mã thành viên không tồn tại");
}

/* ===== KIỂM TRA SÁCH ===== */
$bookFile = "../data/books.json";
$books = json_decode(file_get_contents($bookFile), true);

$foundBook = false;

foreach ($books as &$b) {
    if ($b['id'] === $bookId) {
        if ($b['quantity'] <= 0) {
            die("❌ Sách đã hết");
        }
        $b['quantity']--;
        $foundBook = true;
        break;
    }
}

if (!$foundBook) {
    die("❌ Mã sách không tồn tại");
}

// Lưu lại books.json
file_put_contents(
    $bookFile,
    json_encode($books, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
);

/* ===== GHI PHIẾU MƯỢN ===== */
$borrowFile = "../data/borrows.json";
$borrows = file_exists($borrowFile)
    ? json_decode(file_get_contents($borrowFile), true)
    : [];

$borrowId = time();

$borrows[] = [
    'id'          => $borrowId,
    'member'      => $member,
    'book'        => $bookId,
    'borrow_date' => $date,
    'due'         => date('Y-m-d', strtotime("+$days days")),
    'status'      => 'Đang mượn'
];

file_put_contents(
    $borrowFile,
    json_encode($borrows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Mượn sách thành công</title>
</head>
<body>

<h2>✅ Mượn sách thành công</h2>
<p><b>Mã phiếu:</b> <?= $borrowId ?></p>
<p><b>Mã thành viên:</b> <?= $member ?></p>
<p><b>Mã sách:</b> <?= $bookId ?></p>
<p><b>Ngày mượn:</b> <?= $date ?></p>
<p><b>Hạn trả:</b> <?= date('Y-m-d', strtotime("+$days days")) ?></p>

<a href="borrow_form.php">⬅ Mượn tiếp</a>

</body>
</html>
