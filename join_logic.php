<?php

include("php_settings/db_connect.inc");
$id = $_POST['hiddenId']; //아이디
$pw = md5($_POST['pw']); //비밀번호
$name = $_POST['name']; //이름
$school_num = "00000000"; //학번
$email = $_POST['email']; //이메일 주소

$joinday = date("Y-m-d(H:i)"); // 가입일시 y-m-d-h-i

// 데이터 삽입 쿼리 실행
$result = mysqli_query($db, "INSERT INTO p_members (id, pw, name, school_id, email, joinday) VALUES ('$id', '$pw', '$name', '$school_num', '$email', '$joinday')");

if ($result) {
    // 성공하면 join_complete.php로 리다이렉트
    header('Location: ./join_complete.php');
} else {
    // 실패하면 에러 메시지 출력
    echo "저장에러: " . mysqli_error($db);
}

mysqli_close($db);
?>
