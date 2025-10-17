<?php
session_start();
include "php_settings/db_connect.inc";
include "php_settings/tmdb_config.php";

if (!isset($_SESSION['id']) || $_SESSION['logined'] != 1) {
    echo "<script>alert('로그인이 필요합니다.'); window.location.href = '/login.php';</script>";
    exit;
}

$post_num = isset($_GET['it']) ? intval($_GET['it']) : 0;
$movieid = isset($_GET['movieid']) ? intval($_GET['movieid']) : 0;
$user_id = $_SESSION['id'];

if ($post_num <= 0 || $movieid <= 0) {
    echo "<script>alert('잘못된 접근입니다.'); history.back();</script>";
    exit;
}

$sql = "SELECT * FROM p_mainboard WHERE num = ? AND id = ?";
$stmt = mysqli_prepare($db, $sql);
mysqli_stmt_bind_param($stmt, "is", $post_num, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$post_data = mysqli_fetch_assoc($result);

if (!$post_data) {
    echo "<script>alert('존재하지 않거나 수정 권한이 없는 게시글입니다.'); history.back();</script>";
    exit;
}
mysqli_stmt_close($stmt);

$apiKey = TMDB_API_KEY;
$apiUrl = "https://api.themoviedb.org/3/movie/{$movieid}?api_key={$apiKey}&language=ko-KR";
$response = @file_get_contents($apiUrl);
$movieData = $response ? json_decode($response, true) : null;

if (!$movieData || isset($movieData['status_code'])) {
    echo "<script>alert('영화 정보를 불러올 수 없습니다.'); window.location.href = '/';</script>";
    exit;
}

$movieName = $movieData['title'];
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>게시글 수정 | 무비온</title>
<link rel="icon" href="assets/imgs/logo.svg" type="image/x-icon" />
<link rel="stylesheet" href="css/style.css" />
<link rel="stylesheet" href="movie.css" />
<link rel="stylesheet" href="login.css" />
<style>
.post_main { display: flex; justify-content: center; padding: 20px; }
.post_form_container { width: 600px; background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); display: flex; flex-direction: column; gap: 15px; }
.post_form_container h2 { text-align: center; color: #333; }
.post_form textarea { width: 100%; height: 120px; resize: none; border: 1px solid #ccc; border-radius: 10px; padding: 10px; font-size: 1rem; font-family: inherit; }
.post_form input[type="file"] { display: block; margin-bottom: 10px; }
#imageCanvas { display: block; margin-top: 10px; border-radius: 10px; border: 1px solid #ddd; width: 100%; height: 300px; object-fit: cover; }
.submit_btn { width:100%; padding: 10px; border-radius: 5px; background-color: #d3d3d3; color: #555; border: none; cursor: not-allowed; transition: all 0.3s; margin-top: 15px; }
.submit_btn:enabled { background-color: #3498db; color: white; cursor: pointer; }
.submit_btn:enabled:hover { background-color: #2980b9; }
.image-options { font-size: 0.9rem; color: #555; margin-top: 10px; }
</style>
</head>
<body>
<div class="contents">
    <div class="top" style="width:100%; display:flex; justify-content:right; padding:5px; height:15px;">
        <?php if (isset($_SESSION['id'])): ?>
            <span style="font-weight:bold; color:darkorange"><?= htmlspecialchars($_SESSION['name']) ?>님 환영합니다!</span>&nbsp;
            <a href="/mypage.php">마이페이지</a>&nbsp;
            <a href="/logout.php">로그아웃</a>
        <?php else: ?>
            <a href="/login.php">로그인</a>&nbsp;
            <a href="/join.php">회원가입</a>
        <?php endif; ?>
    </div>

    <header class="header">
        <h1 class="logo"><a href="/"><img class="logoicon" src="assets/imgs/logo.svg" alt="로고">&nbsp;무비<span>온</span></a></h1>
        <div class="searchbox">
            <form id="form" action="search.php" method="GET">
                <input type="text" id="search" name="query" placeholder="어떤 영화를 찾으세요?" autocomplete="off">
                <button type="submit" id="searchbtn"><img src="./assets/imgs/search_icon.svg" alt="검색"></button>
            </form>
        </div>
    </header>

    <nav class="nav">
        <ul>
            <li><a href="https://www.netflix.com/kr/" target="_blank">Netflix</a></li>
            <li><a href="https://watcha.com/browse/theater" target="_blank">WATCHA</a></li>
            <li><a href="https://www.tving.com/onboarding" target="_blank">TVING</a></li>
            <li><a href="https://play.coupang.com/" target="_blank">Coupang play</a></li>
            <li><a href="https://laftel.net/" target="_blank">LAFTEL</a></li>
            <li><a href="https://www.cgv.co.kr/" target="_blank">CGV</a></li>
            <li><a href="https://www.lottecinema.co.kr/" target="_blank">LOTTE CINEMA</a></li>
            <li><a href="https://www.megabox.co.kr/" target="_blank">MEGABOX</a></li>
        </ul>
    </nav>

    <main class="post_main">
        <div class="post_form_container">
            <h2>게시글 수정</h2>
            <span style='width:100%; text-align:center; font-weight:bold; color:#2980b9;'><?= htmlspecialchars($movieName) ?></span>
            <form method="POST" action="rewrite_process_mypage.php" class="post_form" enctype="multipart/form-data" id="postForm">
                <input type="hidden" name="post_num" value="<?= htmlspecialchars($post_data['num']) ?>">
                <input type="hidden" name="movie_id" value="<?= htmlspecialchars($movieid) ?>">

                <input type="file" name="photo" id="id_photo" accept="image/*">
                <canvas id="imageCanvas"></canvas>

                <?php if (!empty($post_data['image'])): ?>
                <div class="image-options">
                    <label>
                        <input type="checkbox" name="delete_image" value="1" id="delete_image_checkbox"> 현재 이미지 삭제
                    </label>
                </div>
                <?php endif; ?>

                <textarea name="content" id="text_field" placeholder="내용을 입력하세요."><?= htmlspecialchars($post_data['content']) ?></textarea>

                <button type="submit" class="submit_btn" id="submitBtn" disabled>수정하기</button>
            </form>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; 2025 이음(조창희, 설유준, 안영준)</p>
        <p>본 홈페이지는 <a href="https://www.themoviedb.org/" target="_blank" rel="noopener noreferrer">TMDB</a> API를 사용하지만, TMDB와 공식적으로 연결되어 있지 않습니다.</p>
        <p>본 프로젝트는 2025 강원대학교 컴퓨터공학과 캡스톤디자인2의 일환으로 제작되었습니다.</p>
    </footer>
</div>

<script>
const canvas = document.getElementById("imageCanvas");
const ctx = canvas.getContext("2d");
const fileInput = document.getElementById("id_photo");
const deleteCheckbox = document.getElementById("delete_image_checkbox");
const textField = document.getElementById("text_field");
const submitBtn = document.getElementById("submitBtn");
const existingImageUrl = "<?= !empty($post_data['image']) ? htmlspecialchars($post_data['image']) : '' ?>";

function drawImageOnCanvas(imageUrl) {
    const img = new Image();
    img.crossOrigin = "Anonymous";
    img.onload = function() {
        canvas.width = 600;
        canvas.height = 300;
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
    };
    img.src = imageUrl;
}

function drawPlaceholder() {
    canvas.width = 600;
    canvas.height = 300;
    ctx.fillStyle = "#f0f0f0";
    ctx.fillRect(0, 0, canvas.width, canvas.height);
    ctx.fillStyle = "#aaa";
    ctx.font = "20px sans-serif";
    ctx.textAlign = "center";
    ctx.textBaseline = "middle";
    ctx.fillText("새 이미지를 선택하거나 이미지를 삭제할 수 있습니다.", canvas.width / 2, canvas.height / 2);
}

function checkFormValidity() {
    const text = textField.value.trim();
    const hasNewImage = fileInput.files.length > 0;
    const hasExistingImage = existingImageUrl !== '';
    const isDeletingOldImage = deleteCheckbox ? deleteCheckbox.checked : false;

    const hasFinalImage = hasNewImage || (hasExistingImage && !isDeletingOldImage);

    submitBtn.disabled = !(text !== '' || hasFinalImage);
}

if (existingImageUrl) {
    drawImageOnCanvas(existingImageUrl);
} else {
    drawPlaceholder();
}

fileInput.addEventListener("change", function(e) {
    const file = e.target.files[0];
    if (deleteCheckbox) deleteCheckbox.checked = false;

    if (!file) {
        if (existingImageUrl) {
            drawImageOnCanvas(existingImageUrl);
        } else {
            drawPlaceholder();
        }
    } else {
        const reader = new FileReader();
        reader.onload = function(evt) {
            drawImageOnCanvas(evt.target.result);
        };
        reader.readAsDataURL(file);
    }
    checkFormValidity();
});

if (deleteCheckbox) {
    deleteCheckbox.addEventListener("change", function() {
        if (this.checked) {
            fileInput.value = "";
            drawPlaceholder();
        } else {
            if (existingImageUrl) {
                drawImageOnCanvas(existingImageUrl);
            }
        }
        checkFormValidity();
    });
}

textField.addEventListener('input', checkFormValidity);

checkFormValidity();
</script>
</body>
</html>