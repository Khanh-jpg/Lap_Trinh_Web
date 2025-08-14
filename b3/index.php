<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once __DIR__ . '/functions.php';

$ketqua = $so1 = $so2 = ""; 
$pheptinh = "cong";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Phép tính trên hai số</title>
</head>
<body>
<h2 style="text-align:center;color:brown;">PHÉP TÍNH TRÊN HAI SỐ</h2>
<form method="post" action="ketqua.php" style="text-align:center;">
    <p>Chọn phép tính:
        <label><input type="radio" name="pheptinh" value="cong" checked> Cộng</label>
        <label><input type="radio" name="pheptinh" value="tru"> Trừ</label>
        <label><input type="radio" name="pheptinh" value="nhan"> Nhân</label>
        <label><input type="radio" name="pheptinh" value="chia"> Chia</label>
    </p>
    <p>Số thứ nhất: <input type="number" step="any" name="so1" required></p>
    <p>Số thứ hai: <input type="number" step="any" name="so2" required></p>
    <p><button type="submit">Tính</button></p>
</form>
</body>
</html>
