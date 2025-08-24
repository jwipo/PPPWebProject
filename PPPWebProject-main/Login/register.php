<?php
$account = $_POST['id']; // 아이디 입력값을 가져옴
$passwd = $_POST['passwd']; // 비밀번호 입력값을 가져옴
$passwd_check = $_POST['passwd_check']; // 비밀번호 확인 입력값을 가져옴

if (!$account) {
    echo "<script>alert('아이디를 입력하지 않았습니다.');</script>"; // 아이디를 입력하지 않았을 때 경고 메시지 출력
    echo "<script>location.href='joinmembership2.html';</script>"; // joinmembership2.html 페이지로 이동
}

$passwd = md5($passwd); // 비밀번호를 md5 해싱
include "../theServer.inc"; // theServer.inc 파일을 포함
$result = mysqli_query($db_conn, "INSERT INTO $forTable VALUES ('$account', '$passwd', 0)"); // 데이터베이스에 새로운 회원 정보 삽입

if ($result) {
    echo "<script>alert('가입완료');</script>"; // 회원가입 완료 메시지 출력
    echo "<script>location.href='login.html';</script>"; // login.html 페이지로 이동
} else {
    // echo "실패!";
    // echo "Error: ".mysql_error()."<br>";
    echo "<script>alert('똑같은 이름의 계정이 있습니다.');</script>"; // 이미 존재하는 계정일 경우 경고 메시지 출력
    echo "<script>location.href='joinmembership2.html';</script>"; // joinmembership2.html 페이지로 이동
}

mysqli_close($db_conn);
?>
