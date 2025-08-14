<?php
function tong($a,$b){ return $a+$b; }
function hieu($a,$b){ return $a-$b; }
function tich($a,$b){ return $a*$b; }
function thuong($a,$b){ return $b==0 ? "Không thể chia cho 0" : $a/$b; }
function laNguyenTo($n){
    if($n<2) return false;
    for($i=2;$i<=sqrt($n);$i++) if($n%$i==0) return false;
    return true;
}
function chanLe($n){ return $n%2==0 ? "Chẵn" : "Lẻ"; }