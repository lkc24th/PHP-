<?php
$a = 1;
if($a > 0 and $a != 0){

    echo"Là số nguyên dương";
}elseif($a < 0 and $a != 0){
    echo"Là số nguyên âm";
}else{
    echo "Không phải là số nguyên";
}
echo"<br/>";




if($a%3 == 0){
    echo "Chia hết cho 3";
}
if($a%5 == 0){
    echo "Chia hết cho 5";
}
echo"<br/>";



if($a==1 || $a==3 || $a==5 || $a== 7 || $a== 8 || $a==10 || $a==12){
    echo"Tháng cho 31 ngày";}
if($a==2){
    echo "Tháng có 28 hoặc 29 ngày";
}else{
    echo "Tháng có 30 ngày";
}
 
$b = -3;
$c = 2;
$delta=($b*$b-4*$a*$c);
$candelta=sqrt($delta);
echo "Giải phương trình bậc 2 ta có:"."<br/>";
if($candelta>=0){
echo "Phương trình có 2 nghiệm:"."<br/>"."x1=".((-$b+$candelta)/2*$a).";"."x2=".((-$b-$candelta)/2*$a);
}else{
    echo "Phương trình vô nghiệm";
}




$m = 2;
$n = 3;
$p = 4;
if($m+$n>$p && $m+$p>$n && $n+$p>$m){
    echo "Là 3 cạnh của một tam giác";
}else{
    echo "Không phải là 3 cạnh của tam giác";
}




    ?>
