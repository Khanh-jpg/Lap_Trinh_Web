<?php
require 'functions.php';
$arr = [15, 29, 39, 19, 17, 4];
$maxValue = findMax($arr);
$minValue = findMin($arr);
$sumValue = sumArray($arr);
$sortedArr = sortArray($arr);
$checkValue = 7;
$isExist = isInArray($arr, $checkValue);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Array Functions</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Array Functions</h1>
    <div class="result">
        <p><b>Mảng ban đầu:</b> <?= implode(", ", [15, 29, 39, 19, 17, 4]) ?></p>
        <p>Giá trị lớn nhất trong mảng: <?= $maxValue ?></p>
        <p>Giá trị nhỏ nhất trong mảng: <?= $minValue ?></p>
        <p>Tổng các phần tử trong mảng: <?= $sumValue ?></p>
        <p>Mảng sau khi sắp xếp: <?= implode(", ", $sortedArr) ?></p>
        <p><?= $checkValue ?> <?= $isExist ? "có" : "không" ?> trong mảng</p>
    </div>
</body>
</html>
