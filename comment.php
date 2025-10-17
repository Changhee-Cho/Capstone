<?php
session_start();
include "php_settings/db_connect.inc";

// 필드 값 안전하게 처리
$place = mysqli_real_escape_string($db, $_POST['post_id']);
$comment = mysqli_real_escape_string($db, $_POST['commented']);
$movieid = isset($_POST['movieid']) ? $_POST['movieid'] : '';  // movieid 값 받기

$id = $_SESSION[id];
$name = $_SESSION[name];
$registday = date("Y-m-d (H:i)");

// 쿼리 실행
$result = mysqli_query($db, "INSERT INTO p_main_comment(id, name, content, registday, hit, place_num)
                             VALUES ('$id', '$name', '$comment', '$registday', 0, '$place')");

if($result){
    // 리다이렉트 시 movieid와 place 값도 함께 전달
    header("Location: ./movie.php?movieid=$movieid#$place");
    exit();
} else {
    // 저장 실패 시 에러 출력
    echo "저장 에러: " . mysqli_error($db) . "<br>";
    echo "Debug info: id='$id', name='$name', comment='$comment', registday='$registday', place='$place'";
}
?>
