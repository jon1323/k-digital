<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>회원 관리 시스템</title>
</head>
<body>
    <a href="join.html">회원가입</a>
    <a href="search.html">회원검색</a><br>

    <h1>회원 관리 시스템</h1>
    <?php
    // 앞에서 넘어온 값 받기
    $uname = $_POST['uname'] ?? 'all';
    $gender = $_POST['r1'] ?? 'all';
    $birth = $_POST['birth'] ?? 'all';
    
    // DB연결
    $dbcon = mysqli_connect('localhost', 'root', '');
    
    //DB 선택
    mysqli_select_db($dbcon, 'web');
    
    //쿼리 전송(select)
    if($uname and $gender == 'all') {
        $query = "select * from member where uname='$uname'";
    } else if($uname and $gender != 'all') {
        $query = "select * from member where uname='$uname' and gender='$gender'";
    } else if($gender != 'all') {
        $query = "select * from member where gender='$gender'";
    } else {
        $query = "select * from member";
    }

    $result = mysqli_query($dbcon, $query);
    
    // 결과값 출력
    while($row = mysqli_fetch_array($result)){
        echo "이름: " . $row['uname'];
        echo "&nbsp;&nbsp;";
        echo "성별: " . $row['gender'];
        echo "&nbsp;&nbsp;";
        echo "생일: " . $row['birth'];
        echo "<br>";
        echo "사진: " . $row['photo'];
        echo "<br>";
        
        // 이미지 출력
        $imagepath = "../user_image/" . $row['photo'];
        echo "<img src='$imagepath' width='150'>";

        echo "<br>";
    }
    // DB 연결 해제
    mysqli_close($dbcon);
    ?>
</body>
</html>