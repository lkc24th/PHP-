<?php
$i = 1;
$tong = 0;
while($i <= 100){
    $tong = $tong + $i;
    $i = $i + 1; 
}
echo"Tổng từ 1 đến 100:".$tong."<br/>";



echo"Nhập vào số tự nhiên n";
$Sum = 0;
$s = (int) readline();
echo "<br/>";
while($i <= $s && ($i % 3 ==0)){
    $Sum = $Sum + $i;
    $i = $i + 1; 
}
echo"Tổng từ 1 đến n và chia hết cho 3:".$Sum."<br/>";
echo"\n";




$fi = [];
$fi[0] = 0; 
$fi[1] = 1; 
$count = 2;

while ($count < 100) {
    
    $fi[$count] = $fi[$count - 1] + $fi[$count - 2];
    $count++;
}

echo "100 số Fibonacci đầu tiên:\n";
for ($i = 0; $i < 100; $i++) {
    echo $fi[$i];
    if ($i < 99) {
        echo ", ";
    }
}










?>