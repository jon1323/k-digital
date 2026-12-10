<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>회원관리 시스템</title>
</head>
<body>
    <h1>회원가입 페이지</h1>    
    <form action = 'j_process.php' enctype="multipart/form-data" method = 'post'>
        ID: <input type = 'text' name = 'uid'><br>
        PW: <input type = 'password' name = 'upw'><br>
        Name: <input type = 'text' name = 'uname'><br>
        Phone: <input type = 'tel' name = 'uphone'><br>
        Photo: <input type= "file" name="uphoto"><br>
        <input type = 'submit' value = '가입'>
    </form>
</body>
</html>