<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>회원 가입</title>
</head>
<body>
    <?php
    // sname 파라미터 넘겨받기
    $search_name = $_GET['search_name'];

    // 파일 열기 member.txt
    $fp = fopen("member.txt", "r");
    
    // 파일 읽기
    while (!feof($fp)) {
        $data = fgetc($fp);
        if($data == ',') {
            echo "<br>";
            continue;
        }
        if($data == ";") {
            echo "<hr>";
            continue;
        }
        echo $data;
    }
    fclose($fp);
?>
</body>
</html>