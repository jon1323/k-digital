<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>쿠키 생성</title>
</head>
<body>
    <?php
        session_start();
        $_SESSION['userid'] = 'kt';
        $_SESSION['time'] = time();
        echo '세션 시작';
    ?>
</body>
</html>