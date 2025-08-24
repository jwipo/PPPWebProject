<?php
session_start();
session_destroy();

// 세션을 시작하고 파기합니다.
echo "<script>alert('로그아웃 하였습니다.');</script>";
// 로그아웃 알림을 띄웁니다.
echo "<script>location.href='../Main/main.php';</script>";
// 메인 페이지로 이동합니다.
?>
