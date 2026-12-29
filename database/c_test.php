<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>쿠키 생성</title>
</head>
<body>
    <?php
        $result = setcookie('userid', 'kt', time() + 5); //120초, 2분
        if($result) {
            echo "쿠키생성, 2분 지속";
        }
        else {
            echo "쿠키생성 실패";
        }
    ?>

</body>
</html>