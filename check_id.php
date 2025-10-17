<?php
// DB 연결 설정 파일 포함
include "php_settings/db_connect.inc";

// POST로 전달된 아이디 값 받기
$id = isset($_POST['id']) ? $_POST['id'] : '';

// 아이디가 비어있으면 처리 종료
if (empty($id)) {
    echo "아이디를 입력하세요.";
    exit;
}

// SQL 쿼리: 사용자가 입력한 아이디가 데이터베이스에 있는지 확인
$sql = "SELECT * FROM p_members WHERE id = '$id'";
$result = mysqli_query($db, $sql);

// 쿼리 실행 오류 처리
if (!$result) {
    echo "쿼리 실행 오류: " . mysqli_error($db);
    exit;
}

// 아이디가 이미 존재하는지 확인
if (mysqli_num_rows($result) > 0) {
    // 아이디가 이미 존재하는 경우
    echo "exists";
} else {
    // 아이디가 사용 가능한 경우
    echo "available";
}
?>
