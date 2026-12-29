<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>쿠키 실습2</title>
</head>
<body>
    <?php
    session_start();
        if(isset($_COOKIE['userid'])){
            $userid = $_COOKIE['userid'];
            echo "Welcome!";
        }
        else {
            echo "ACcess Denied";
        }
    ?>
</body>
</html>