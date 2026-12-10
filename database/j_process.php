<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>회원 관리 시스템</title>
</head>
<body>
    <h1>회원 관리 시스템</h1>
    <?php
    // 전송된 데이터 넘겨 받기
    $uname = $_POST['uname'];

    $gender = $_POST['r1'];

    $birth = $_POST['birth'];

    // 데이터베이스 접속
    $dbcon = mysqli_connect('localhost', 'root', '');
    // 데이터베이스 선택
    mysqli_select_db($dbcon, 'web');

    
    // 질의 전송(insert)
    $query = "insert into member values('$uname', '$gender', '$birth')";
    $result = mysqli_query($dbcon, $query);


    if($result){
        echo $uname."님의 회원가입이 완료되었습니다.";
    } else {
        echo "<p>회원가입에 실패했습니다.</p>";
    }
    // 데이터베이스 접속 해제
    mysqli_close($dbcon);
    ?>

</body>