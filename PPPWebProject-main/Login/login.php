<?php
$id = $_POST['account']; // 사용자가 입력한 계정 이름을 가져옴
$passwd = $_POST['passwd']; // 사용자가 입력한 비밀번호를 가져옴

if (!$id) { // 계정 이름이 비어있는 경우
    echo "<script>alert('계정이름을 입력하세요')</script>"; // 알림 메시지 출력
    echo "<script>location.href='login.html';</script>"; // login.html 페이지로 이동
}

if (!$passwd) { // 비밀번호가 비어있는 경우
    echo "<script>alert('비번을 입력하세요')</script>"; // 알림 메시지 출력
    echo "<script>location.href='login.html';</script>"; // login.html 페이지로 이동
}

$passwd = md5($passwd); // 비밀번호를 md5 해싱

include "../theServer.inc"; // theServer.inc 파일을 포함
// echo "\$id: ".$id."<br>";
// echo "\$password: ".$passwd."<br>";

$result = mysqli_query($db_conn, "SELECT * FROM $forTable WHERE account='$id' && password='$passwd'"); // 입력된 계정 이름과 비밀번호로 데이터베이스에서 조회

if ($result) { // 조회 결과가 있는 경우
    session_start(); // 세션 시작
    
    $_SESSION['is_login'] = true; // 로그인 상태를 true로 설정
    $_SESSION['id'] = $id; // 사용자의 계정 이름을 세션에 저장

    // echo "\$_SESSION: ".$_SESSION['id']."<br>";
    echo "<script>alert('안녕하세요 $id 님.')</script>"; // 환영 메시지 출력
    echo "<script>location.href='../Main/main.php';</script>"; // Main 페이지로 이동
} else { // 조회 결과가 없는 경우
    echo "<script>alert('계정이나 비번이 틀렸습니다.')</script>"; // 알림 메시지 출력
    echo "<script>location.href='login.html';</script>"; // login.html 페이지로 이동
}

mysqli_close($db_conn); // 데이터베이스 연결 종료
?>

