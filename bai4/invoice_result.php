<?php
function e($s){return htmlspecialchars($s);}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$itemNames = $_POST['item_name'] ?? [];
$qtys = $_POST['qty'] ?? [];
$prices = $_POST['price'] ?? [];
$discount = (int)($_POST['discount'] ?? 0);
$vat = (int)($_POST['vat'] ?? 0);
$payment = $_POST['payment'] ?? '';

$items = [];
$subtotal = 0;

for($i=0;$i<count($itemNames);$i++){
    if($itemNames[$i] && $qtys[$i]>0 && $prices[$i]>0){
        $total = $qtys[$i] * $prices[$i];
        $subtotal += $total;
        $items[] = [
            'name'=>$itemNames[$i],
            'qty'=>$qtys[$i],
            'price'=>$prices[$i],
            'total'=>$total
        ];
    }
}

if (!$phone || empty($items)) {
    die("❌ Thiếu SĐT hoặc chưa có dòng hàng hợp lệ");
}

$discountMoney = $subtotal * $discount / 100;
$vatMoney = ($subtotal - $discountMoney) * $vat / 100;
$grandTotal = $subtotal - $discountMoney + $vatMoney;

$invoice = [
    'customer'=>compact('name','email','phone'),
    'items'=>$items,
    'subtotal'=>$subtotal,
    'discount'=>$discount,
    'vat'=>$vat,
    'total'=>$grandTotal,
    'payment'=>$payment,
    'time'=>date('Y-m-d H:i:s')
];

$file = "../data/invoices/invoice_".time().".json";
file_put_contents($file, json_encode($invoice, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Hóa đơn</title>
<style>
table{border-collapse:collapse;width:80%;margin:auto}
td,th{border:1px solid #ccc;padding:8px}
th{background:#2c3e50;color:white}
</style>
</head>
<body>

<h2 style="text-align:center">🧾 HÓA ĐƠN</h2>

<table>
<tr><th>Mặt hàng</th><th>SL</th><th>Đơn giá</th><th>Thành tiền</th></tr>
<?php foreach($items as $it): ?>
<tr>
<td><?=e($it['name'])?></td>
<td><?=$it['qty']?></td>
<td><?=number_format($it['price'])?></td>
<td><?=number_format($it['total'])?></td>
</tr>
<?php endforeach; ?>
</table>

<p style="width:80%;margin:auto">
Tạm tính: <?=number_format($subtotal)?> VND<br>
Giảm giá: <?=number_format($discountMoney)?> VND<br>
VAT: <?=number_format($vatMoney)?> VND<br>
<b>Tổng thanh toán: <?=number_format($grandTotal)?> VND</b>
</p>

</body>
</html>
