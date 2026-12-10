<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>웹 프로그래밍</title>
</head>
<body>
    
<?php
    $uname = $_POST['uname'];
    $upwd = $_POST['upwd'];
    $r1 = $_POST['r1'];
    $isset = isset($_POST['c1']);

    switch($r1)
    {
        case "M":
            echo "남자입니다.<br>";
            break;
        case "F":
            echo "여자입니다.<br>";
            break;
        default:
            echo "성별을 선택하지 않았습니다.<br>";
    }

    $option = $_POST['choice1'];
    if($option == "kr")
    {
        echo "<img src='./images/korea.png' width='100' height='100'> <br>";
    }
    else if($option == "cn")
    {
        echo "<img src='./images/china.png' width='100' height='100'> <br>";
    }
    else if($option == "jp")
    {
        echo "<img src='./images/japan.png' width='100' height='100'> <br>";
    }
    else
    {
        echo "국가를 선택하지 않았습니다.<br>";
    }

    echo "안녕하세요 $uname 님<br>";
    echo "입력하신 비밀번호는 $upwd 입니다.<br>";
?>




<button type="button" onclick="window.location.href='interface.html'">HTML 페이지로 돌아가기</button>

</body>
</html>