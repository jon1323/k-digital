<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>회원가입</title>
</head>
<body>
    <h1>회원가입</h1>
    <form action="join_process.php" method="post" enctype="multipart/form-data">
        <label for="uname">이름:</label>
        <input type="text" id="uname" name="uname" required>
        <br>

        <label for="phone">전화번호:</label>
        <input type="tel" id="phone" name="phone" required>
        <br>

        <label for="uphoto">사진:</label>
        <input type="file" id="uphoto" name="uphoto" accept="image/*" required>
        <br>

        <button type="submit">가입하기</button>
    </form>
</body>
</html>
