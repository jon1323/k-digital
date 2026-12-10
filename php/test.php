<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>웹 프로그래밍</title>
</head>
<body>

    <form action="test.php" method="post">
        이름: <input type="text" maxlength="3" value="20" readonly name="uname"> <br>
        <select name="birth">
            <option value="none">생일</option>
            <option value="month">월</option>
            <option value="day">일</option>

            <?php
            $currentYear = date("Y");
            $endYear = $currentYear - 100;
            for ($year = $endYear; $year <= $currentYear; $year++) {
                echo "<option value='$year'>$year</option>";
            }
            for ($month = 1; $month <= 12; $month++) {
                echo "<option value='$month'>$month</option>";
            }
            for ($day = 1; $day <= 31; $day++) {
                echo "<option value='$day'>$day</option>";
            }
            ?>

        </select> <br>
        submit: <input type="submit" value="입력완료"> <br>
        <!-- Password: <input type="password" maxlength="5" placeholder="GG" name="upwd" required> <br>
        // submit: <input type="submit" value="전송"> <br>

        // <input type="checkbox" name="c1" value="c1" checked> 선택1 <br>
        // <input type="checkbox" name="c2" value="c2"> 선택2 <br>
        //             }
        //     }
        // </select> <br>
        // submit: <input type="submit" value="입력완료"> <br>

        // Password: <input type="password" maxlength="5" placeholder="GG" name="upwd" required> <br>
        // submit: <input type="submit" value="전송"> <br>

        // <input type="checkbox" name="c1" value="c1" checked> 선택1 <br>
        // <input type="checkbox" name="c2" value="c2"> 선택2 <br>
        // <input type="checkbox" name="c3" value="c3"> 선택3 <br>

        // <input type="radio" name="r1" value="M" checked> 남자
        // <input type="radio" name="r1" value="F"> 여자
        // <input type="radio" name="r1" value="choice3"> X <br>
        
        // <input type="file" name="upfile" accept=".jpg, .png, .gif"> <br>

        // <input type="button" value="버튼" onmouseover="alert('마우스가 올라갔습니다.')"> <br>
        // <textarea name="memo" rows="5" cols="30" placeholder="메모를 입력하세요." disabled> hello
        // </textarea> <br>

        // <input type="range" name="n1" min="0" max="5">
        // <input type="date">
        // <input type="month">
        // <input type="week"> <br>
        
        // <select name = choice1 size = 1>
        //     <option> -국가 선택-
        //     <option value="kr">KOREA</option>
        //     <option value="cn">CHINA</option>
        //     <option value="jp">JAPAN</option>
        // </select>
        // <input type="hidden" name="h1" value="hidden"> <br> -->
    </form><br>
</body>
</html>