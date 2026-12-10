<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
</head>
<body>
    <?php
        $fp = fopen('record.txt', 'r+');
        $count = fgets($fp, 4096);
        echo "방문자 수 : <font color=red> $count 명</font>";
        $count += 1;
        fseek($fp, 0);
        fwrite($fp, $count);
        fclose($fp);
    ?>
</body>
</html>