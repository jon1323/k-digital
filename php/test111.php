<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>웹 프로그래밍 실습</title>
</head>
<body>
    hello world <br>
<?php
    $payment = 3000;
    $price = 800;
    $num = 3;
    $total = $payment - ($price * $num);
    echo "단가: " . $price . "<br>";
    echo "지불액: " . $num*$price . "<br>";
    echo "거스름돈: " . $total . "<br><br>";
?>

<?php
 for($i=2; $i<=9; $i++){
    for($j=1; $j<=9; $j++){
        echo $i . " * " . $j . " = " . $i*$j . "<br>";
    }
    echo "------------------------------<br>";
 }
?>

</body>
</html>