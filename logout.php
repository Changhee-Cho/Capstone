<?php
session_start();  // 세션 시작
session_unset();  // 세션 변수 제거
session_destroy();  // 세션 종료

// 리다이렉트
header('Location: /');  // 루트 페이지로 리다이렉트
exit();  // 이후 코드를 실행하지 않도록 exit() 호출
?>
