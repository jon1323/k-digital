<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>회원 관리 시스템</title>
</head>
<body>
    <h1>회원 관리 시스템</h1>
    <?php
    // 앞에서 넘어온 값 받기
    $uname = $_POST['uname'];
    $gender = $_POST['r1'];
    // DB연결
    $dbcon = mysqli_connect('localhost', 'root', '');
    //DB 선택
    mysqli_select_db($dbcon, 'web');
    //쿼리 전송(select)
    $query = "select * from member where uname='$uname'";
    // 결과값 출력
    $result = mysqli_query($dbcon, $query);

    echo $row['uname'];
    echo $row['gender'];
    

    // DB 연결 해제
    mysqli_close($dbcon);
</body>
</html>