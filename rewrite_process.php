<?php
session_start();
include "php_settings/db_connect.inc";

if (!isset($_SESSION['id']) || $_SESSION['logined'] != 1) {
    echo "<script>alert('로그인 후 이용 가능합니다.'); window.location.href = '/login.php';</script>";
    exit;
}

$post_num = filter_input(INPUT_POST, 'post_num', FILTER_VALIDATE_INT);
$movie_id = filter_input(INPUT_POST, 'movie_id', FILTER_VALIDATE_INT);
$content = $_POST['content'];
$delete_image = isset($_POST['delete_image']) ? 1 : 0;
$user_id = $_SESSION['id'];

if (!$post_num || !$movie_id) {
    echo "<script>alert('잘못된 접근입니다.'); history.back();</script>";
    exit;
}

$sql_select = "SELECT image, image_name FROM p_mainboard WHERE num = ? AND id = ?";
$stmt_select = mysqli_prepare($db, $sql_select);
mysqli_stmt_bind_param($stmt_select, "is", $post_num, $user_id);
mysqli_stmt_execute($stmt_select);
$result_select = mysqli_stmt_get_result($stmt_select);
$original_post = mysqli_fetch_assoc($result_select);

if (!$original_post) {
    echo "<script>alert('수정 권한이 없습니다.'); history.back();</script>";
    exit;
}
mysqli_stmt_close($stmt_select);

$image_path = $original_post['image'];
$image_name = $original_post['image_name'];

if (isset($_FILES['photo']) && $_FILES['photo']['error'] == UPLOAD_ERR_OK) {
    if (!empty($original_post['image']) && file_exists($original_post['image'])) {
        unlink($original_post['image']);
    }

    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
    $file_name = $_FILES['photo']['name'];
    $file_tmp = $_FILES['photo']['tmp_name'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    if (in_array($file_ext, $allowed_ext)) {
        $upload_dir = "upload/mainboard/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $new_file_name = uniqid('', true) . '.' . $file_ext;
        $image_name = $new_file_name;
        $image_path = $upload_dir . $new_file_name;

        if (!move_uploaded_file($file_tmp, $image_path)) {
            echo "<script>alert('파일 업로드 중 오류가 발생했습니다.'); history.back();</script>";
            exit;
        }
    } else {
        echo "<script>alert('허용되지 않는 파일 형식입니다.'); history.back();</script>";
        exit;
    }
} elseif ($delete_image == 1) {
    if (!empty($original_post['image']) && file_exists($original_post['image'])) {
        unlink($original_post['image']);
    }
    $image_path = "";
    $image_name = "";
}

$sql_update = "UPDATE p_mainboard SET content = ?, image = ?, image_name = ? WHERE num = ?";
$stmt_update = mysqli_prepare($db, $sql_update);
mysqli_stmt_bind_param($stmt_update, "sssi", $content, $image_path, $image_name, $post_num);
$result = mysqli_stmt_execute($stmt_update);

if ($result) {
    echo "<script>
            alert('게시글이 성공적으로 수정되었습니다.');
            window.location.href = 'movie.php?movieid={$movie_id}#{$post_num}';
          </script>";
} else {
    echo "<script>
            alert('게시글 수정에 실패했습니다.');
            history.back();
          </script>";
}

mysqli_stmt_close($stmt_update);
mysqli_close($db);
?>