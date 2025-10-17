<?php
session_start();
include "php_settings/db_connect.inc";

// ==========================================================
// 1. 보안 검사: 로그인 상태 확인
// ==========================================================
if (!isset($_SESSION['id']) || $_SESSION['logined'] != 1) {
    echo "<script>
            alert('로그인 후 이용 가능합니다.');
            window.location.href = '/login.php';
          </script>";
    exit;
}

// ==========================================================
// 2. 폼 데이터 수신 및 유효성 검사
// ==========================================================
$movie_id = filter_input(INPUT_POST, 'movie_id', FILTER_VALIDATE_INT);
$content = $_POST['content'];
$id = $_SESSION['id'];
$name = $_SESSION['name'];

if ($movie_id === false || $movie_id <= 0) {
    echo "<script>alert('잘못된 영화 정보입니다.'); history.back();</script>";
    exit;
}

if (empty(trim($content)) && (!isset($_FILES['photo']) || $_FILES['photo']['error'] != 0)) {
    echo "<script>alert('글 내용이나 이미지를 하나 이상 입력해야 합니다.'); history.back();</script>";
    exit;
}

$image_path = "";
$image_name = "";

// ==========================================================
// 3. 파일 업로드 처리 (이미지가 첨부된 경우)
// ==========================================================
if (isset($_FILES['photo']) && $_FILES['photo']['error'] == UPLOAD_ERR_OK) {
    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

    $file_name = $_FILES['photo']['name'];
    $file_tmp = $_FILES['photo']['tmp_name'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    if (in_array($file_ext, $allowed_ext)) {
        $upload_dir = "upload/mainboard/";

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // ⭐ 핵심: 덮어쓰기 방지를 위해 고유한 파일명을 생성합니다.
        $new_file_name = uniqid('', true) . '.' . $file_ext;

        $image_name = $new_file_name; // DB에는 이 새로운 이름을 저장
        $image_path = $upload_dir . $new_file_name; // 전체 경로도 새로운 이름으로 설정

        // 서버에 저장할 때도 새로운 이름으로 저장합니다.
        if (move_uploaded_file($file_tmp, $image_path)) {
            // 업로드 성공
        } else {
            echo "<script>alert('파일 업로드 중 오류가 발생했습니다. 폴더 권한을 확인하세요.'); history.back();</script>";
            exit;
        }
    } else {
        echo "<script>alert('허용되지 않는 파일 형식입니다. (jpg, jpeg, png, gif만 가능)'); history.back();</script>";
        exit;
    }
}

// ==========================================================
// 4. 데이터베이스에 저장 (SQL 인젝션 방지를 위한 Prepared Statement)
// ==========================================================
$sql = "INSERT INTO p_mainboard (id, name, content, movie_id, registday, hit, image, image_name)
        VALUES (?, ?, ?, ?, NOW(), 0, ?, ?)";

$stmt = mysqli_prepare($db, $sql);

if ($stmt === false) {
    die('MySQL prepare error: ' . mysqli_error($db));
}

mysqli_stmt_bind_param($stmt, "ssisss", $id, $name, $content, $movie_id, $image_path, $image_name);

$result = mysqli_stmt_execute($stmt);

// ==========================================================
// 5. 최종 결과에 따른 처리
// ==========================================================
if ($result) {
    echo "<script>
            alert('게시글이 성공적으로 등록되었습니다.');
            window.location.href = 'movie.php?movieid={$movie_id}';
          </script>";
} else {
    echo "<script>
            alert('게시글 등록에 실패했습니다. 데이터베이스 오류.');
            history.back();
          </script>";
}

mysqli_stmt_close($stmt);
mysqli_close($db);
?>