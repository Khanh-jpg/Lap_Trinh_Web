<?php
require_once __DIR__ . '/functions.php';

$so1 = (float)($_POST['so1'] ?? 0);
$so2 = (float)($_POST['so2'] ?? 0);
$pheptinh = $_POST['pheptinh'] ?? 'cong';

switch ($pheptinh) {
    case 'cong':  $ketqua = tong($so1,$so2);  break;
    case 'tru':   $ketqua = hieu($so1,$so2);  break;
    case 'nhan':  $ketqua = tich($so1,$so2);  break;
    case 'chia':  $ketqua = thuong($so1,$so2);break;
    default:      $ketqua = "Phép tính không hợp lệ";
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>Kết quả</title>
</head>
<body>
<h2 style="text-align:center;color:green;">KẾT QUẢ PHÉP TÍNH</h2>
<div style="text-align:center;">
    <p><b>Kết quả:</b> <?= $ketqua ?></p>
    <p>Số 1: <?= chanLe($so1) . ' - ' . (laNguyenTo($so1)?'Nguyên tố':'Không nguyên tố') ?></p>
    <p>Số 2: <?= chanLe($so2) . ' - ' . (laNguyenTo($so2)?'Nguyên tố':'Không nguyên tố') ?></p>
    <p><button onclick="window.history.back()">Quay lại</button></p>
</div>
</body>
</html>
