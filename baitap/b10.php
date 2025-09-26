<?php
$s = 5;
switch ($s) {
    case $s > 0:
        echo "Là số nguyên dương";
        break;
    case $s < 0:
        echo "Là số nguyên âm";
        break;
    case $s == 0:
        echo "Không phải nguyên âm cũng không phải nguyên dương";
        break;
}
echo "<br/>";

switch ($s) {
    case $s % 3 == 0:
        echo "Chia hết cho 3";
        break;
    case $s % 5 == 0:
        echo "Chia hết cho 5";
        break;
}
echo "<br/>";



switch ($s) {
    case ($s == 1 || $s == 3 || $s == 5 || $s == 7 || $s == 8 || $s == 10 || $s == 12):
        echo "Tháng có 31 ngày";
        break;
    case ($s == 2):
        echo "Tháng có 28 hoặc 29 ngày";
        break;
    default:
        echo "Tháng có 30 ngày";
        break;
}
echo "<br/>";




$a = 1;
$b = 56;
$c = 6;
$delta = ($b * $b - 4 * $a * $c);
$candelta = sqrt($delta);
switch ($delta) {
    case ($delta >= 0):
        echo "Phương trình có 2 nghiệm:"."<br/>"."x1=".((-$b+$candelta)/2*$a).";"."x2=".((-$b-$candelta)/2*$a);break;
    case ($delta < 0):
        echo "Phương trình vô nghiệm";break;
    }
echo "<br/>";






$m = 2;
$n = 3;
$p = 4;
$bt = ($m+$n > $p) ||  ($m+$p > $n) || ($n+$p > $m);
switch ($bt){
   case (true):
          echo "Là 3 cạnh của một tam giác";break;
   default:
          echo "Không phải là 3 cạnh của tam giác";break;
}













?>
