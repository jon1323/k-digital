<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">    
    <title>회원가입</title>
</head>
<body>
    <?php
        $uname = $_POST['uname'];
        $phone = $_POST['phone'];

        $dir = './user_image';
        $file_name = $_FILES['uphoto']['name'];
        $imagepath = $dir.$file_name;
        move_uploaded_file($_FILES['uphoto']['tmp_name'], $imagepath);

        echo "환영합니다." . $uname . "님<br>";
        echo $phone . "으로 연락드리겠습니다.<br>";
        echo "<img src='" . $imagepath . "' width='200px' height='200px'><br>";

        // 파일 연결, 파일 열기
        $fp = fopen("member.txt", "a");

        // 데이터 저장(적절한 구분자 넣기)
        $record = $uname . "," . $phone . "," . $imagepath . "\n";
        fwrite($fp, $record);
        
        //파일 연결 해제
        fclose($fp);
    ?>

    <br><br>
    [회원검색]
    <formaction = 'search.php' method = 'get'>
        <input type = 'text' name = 'search_name' placeholder = '이름을 입력하세요'>
        <input type = 'submit' value = '검색'>
</body>
</html>