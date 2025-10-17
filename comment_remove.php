<?php
include "php_settings/db_connect.inc";
session_start();

// 로그인 확인
if (!isset($_SESSION['id'])) {
    header('Location: ./login.php');
    exit;
}

// GET 파라미터 받기
$it = isset($_GET['it']) ? intval($_GET['it']) : null;
$movieid = isset($_GET['movieid']) ? intval($_GET['movieid']) : null;

if (!$it) {
    echo "잘못된 접근입니다.";
    exit;
}

// 삭제 전 place_num 조회
$search = mysqli_query($db, "SELECT place_num FROM p_main_comment WHERE num='$it'");
$row = mysqli_fetch_assoc($search);

if (!$row) {
    echo "<script>alert('존재하지 않는 댓글입니다.')</script>";
    exit;
}

// 삭제 실행 (본인 댓글만 가능)
$result = mysqli_query($db, "DELETE FROM p_main_comment WHERE num='$it' AND id='{$_SESSION['id']}'");

if ($result && mysqli_affected_rows($db) > 0) {
    // 이동할 URL 구성
    $redirectUrl = "./movie.php?movieid=" . $movieid . "#" . $row['place_num'];

    header("Location: " . $redirectUrl);
    // 자바스크립트 alert 후 이동

} else {
    echo "비정상 경로로 접근했습니다.";
}
?>
