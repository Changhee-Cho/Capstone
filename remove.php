<?php
include "php_settings/db_connect.inc";
session_start();

if (!isset($_SESSION['id'])) {
    echo "<script>
        alert('로그인 후 이용 가능합니다.');
        window.location.href = './login.php';
    </script>";
    exit;
}

$id = $_SESSION['id'];
$movieid = isset($_GET['movieid']) ? intval($_GET['movieid']) : 0;
$it = isset($_GET['it']) ? intval($_GET['it']) : 0;

if ($it <= 0) {
    echo "<script>alert('잘못된 접근입니다.'); history.back();</script>";
    exit;
}

// 게시글 조회 (본인 글인지 확인)
$result = mysqli_query($db, "SELECT * FROM p_mainboard WHERE num=$it");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "<script>alert('존재하지 않는 글입니다.'); history.back();</script>";
    exit;
}

// 게시자가 다른 경우 → 접근 차단
if ($row['id'] !== $id) {
    echo "<script>alert('삭제 권한이 없습니다.'); history.back();</script>";
    exit;
}

// 첨부 이미지 삭제
if (!empty($row['image']) && file_exists($row['image'])) {
    unlink($row['image']);
}

// 게시글 및 댓글 삭제
mysqli_query($db, "DELETE FROM p_mainboard WHERE num=$it");
mysqli_query($db, "DELETE FROM p_main_comment WHERE place_num=$it");

// 삭제 완료 후 리다이렉트
header("Location: ./movie.php?movieid={$movieid}");
exit;
?>
