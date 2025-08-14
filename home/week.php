<?php
$baiTapTuan1 = [
  [
    'ten' => 'Bài 1: Hello World',
    'link' => '../b1.php',
    'trang_thai' => 'HOÀN THÀNH'
  ],
  [
    'ten' => 'Bài 2: Bảng danh sách',
    'link' => '../b2.php',
    'trang_thai' => 'HOÀN THÀNH'
  ],
  [
    'ten' => 'Bài 3: Tính tổng 2 số',
    'link' => '../b3/index.php',
    'trang_thai' => 'HOÀN THÀNH'
  ],
  [
    'ten' => 'Bài 4: Tìm giá trị',
    'link' => '../b4/index.php',
    'trang_thai' => 'HOÀN THÀNH'
  ]
];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <title>Tuần 1 - Bài Tập</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <div class="container">
    <h1>Bài Tập Tuần 1</h1>
    <div class="grid">
      <?php foreach ($baiTapTuan1 as $index => $bai): ?>
        <a href="<?= $bai['link'] ?>" class="card" target="_blank">
          <div class="number"><?= str_pad($index + 1, 2, '0', STR_PAD_LEFT) ?></div>
          <h2><?= $bai['ten'] ?></h2>
          <div class="status completed"><?= $bai['trang_thai'] ?></div>
        </a>
      <?php endforeach; ?>
    <div class="back-container">
  <a href="index.php" class="back-btn">← Quay lại trang chủ</a>
</div>
</body>
</html>
