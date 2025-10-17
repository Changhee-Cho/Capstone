<?php
session_start();
include "php_settings/db_connect.inc";
include "php_settings/tmdb_config.php";

if (!isset($_SESSION['id']) || $_SESSION['logined'] != 1) {
    echo "<script>alert('로그인이 필요합니다.'); window.location.href = '/login.php';</script>";
    exit;
}

$user_id = $_SESSION['id'];

$sql = "SELECT * FROM p_mainboard WHERE id = ? ORDER BY num DESC";
$stmt = mysqli_prepare($db, $sql);
mysqli_stmt_bind_param($stmt, "s", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>마이페이지 | 무비온</title>
    <link rel="icon" href="assets/imgs/logo.svg" type="image/x-icon" />
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="movie.css" />
    <style>
        .no-posts-container { display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 80px 20px; min-height: 400px; border-radius: 16px; background: linear-gradient(145deg, #fefefe, #f5f5f5); box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05); }
        .no-posts-icon { width: 90px; height: 90px; opacity: 0.7; margin-bottom: 20px; }
        .no-posts-container h4 { font-size: 1.4rem; color: #333; margin-bottom: 10px; font-weight: 600; }
        .no-posts-container p { color: #666; font-size: 1rem; line-height: 1.5; }
        .no-posts-btn { margin-top: 25px; background-color: darkorange; color: #fff; border: none; border-radius: 8px; padding: 10px 20px; font-size: 0.95rem; cursor: pointer; transition: background 0.3s; }
        .no-posts-btn:hover { background-color: #ff9b24; }
        .mypage-title { font-size: 2rem; text-align: center; margin: 20px 0 30px 0; color: #333; }
        .post-movie-header { display: flex; align-items: center; gap: 15px; padding: 12px; margin-bottom: 15px; border-radius: 8px; background-color: #f8f9fa; border: 1px solid #e9ecef; text-decoration: none; color: inherit; transition: box-shadow 0.3s ease, transform 0.3s ease; }
        .post-movie-header:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .post-movie-header .poster { width: 50px; height: 75px; object-fit: cover; border-radius: 4px; flex-shrink: 0; }
        .post-movie-header .info h5 { margin: 0; font-size: 1.1rem; font-weight: 600; color: #333; }
        .post-movie-header .info p { margin: 4px 0 0 0; font-size: 0.9rem; color: #777; }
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

    <main class="mypage-main" id="main">
        <h2 class="mypage-title"><?= htmlspecialchars($_SESSION['name']) ?>님의 게시글</h2>

        <div class="snsbox" style="width: 80%; margin: 0 auto;">
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $comm_result = mysqli_query($db, "SELECT * FROM p_main_comment WHERE place_num={$row['num']} ORDER BY num ASC");
                $comment = nl2br(htmlspecialchars($row['content']));

                $post_movie_id = $row['movie_id'];
                $movie_title = "제목 정보 없음";
                $poster_path = "assets/imgs/no_image_placeholder.png";
                $release_year = "";

                $api_key = TMDB_API_KEY;
                $url = "https://api.themoviedb.org/3/movie/{$post_movie_id}?api_key={$api_key}&language=ko-KR";
                $movie_response = @file_get_contents($url);
                if ($movie_response !== false) {
                    $movie_data = json_decode($movie_response, true);
                    if ($movie_data && !isset($movie_data['status_code'])) {
                        $movie_title = htmlspecialchars($movie_data['title']);
                        if (!empty($movie_data['poster_path'])) {
                            $poster_path = 'https://image.tmdb.org/t/p/w200' . $movie_data['poster_path'];
                        }
                        if (!empty($movie_data['release_date'])) {
                            $release_year = substr($movie_data['release_date'], 0, 4);
                        }
                    }
                }

                echo '<div class="message" id="' . $row['num'] . '">';

                echo '
                <a href="movie.php?movieid=' . $row['movie_id'] . '" class="post-movie-header">
                    <img src="' . $poster_path . '" alt="' . $movie_title . ' 포스터" class="poster">
                    <div class="info" style="display:flex; flex-direction:column">
                        <h5>' . $movie_title . '</h5>
                        <p>' . $release_year . '</p>
                    </div>
                </a>
                ';

                echo '  <div class="head">';
                echo '      <div class="author">';
                echo '          <img src="imgs/image05.png">';
                echo '          <div class="author_info">';
                echo '              <h5>' . htmlspecialchars($row['name']) . '</h5>';
                echo '              <span>' . htmlspecialchars($row['registday']) . '</span>';
                echo '          </div>';
                echo '      </div>';
                echo '  </div>';

                echo '  <div class="msg_body">';
                if (!empty($row['image']) && !empty($row['image_name'])) {
                    echo '<div class="imgbox"><img src="' . htmlspecialchars($row['image']) . '" alt="게시 이미지"></div>';
                }
                echo '      <div class="msg">' . $comment . '</div>';
                if (isset($_SESSION['id']) && $row['id'] == $_SESSION['id']) {
                    echo '<div class="task">
                            <a style="color:blue" href="rewrite_mypage.php?it=' . $row['num'] . '&movieid=' . $row['movie_id'] . '">수정</a>
                            <a style="color:red" href="remove_mypage.php?it=' . $row['num'] . '&movieid=' . $row['movie_id'] . '">삭제</a>
                        </div>';
                }
                echo '  </div>';

                echo '<div class="commentbox">';
                echo '<div class="comments">';
                if (mysqli_num_rows($comm_result) > 0) {
                    while ($c = mysqli_fetch_assoc($comm_result)) {
                        echo '<div class="comment_item">';
                        echo '  <span class="nick">' . htmlspecialchars($c['name']) . '</span>: <span class="content">' . htmlspecialchars($c['content']) . '</span>';
                        if (isset($_SESSION['id']) && $c['id'] == $_SESSION['id']) {
                            echo ' <a href="comment_remove_mypage.php?it=' . $c['num'] . '&movieid=' . $row['movie_id'] . '" class="delete-btn">×</a>';
                        }
                        echo '</div>';
                    }
                } else {
                    echo '<div class="comment_item">댓글이 없습니다.</div>';
                }
                echo '</div>';

                echo '<form method="post" action="comment_mypage.php">';
                echo '  <input type="text" name="commented" class="commentInput" placeholder="댓글 달기" required>';
                echo '  <input type="hidden" name="post_id" value="' . $row['num'] . '">';
                echo '  <input type="hidden" name="movieid" value="' . $row['movie_id'] . '">';
                echo '  <button type="submit" data-name="comment">게시</button>';
                echo '</form>';

                echo '</div>';
                echo '</div>';
            }
        } else {
            echo '
                <div class="no-posts-container">
                    <h4>작성한 게시글이 없습니다.</h4>
                    <p>좋아하는 영화를 찾아 첫 감상평을 남겨보세요!</p>
                    <button class="no-posts-btn" onclick="location.href=\'/\'">영화 보러 가기</button>
                </div>
            ';
        }
        ?>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; 2025 이음(조창희, 설유준, 안영준)</p>
        <p>본 홈페이지는 <a href="https://www.themoviedb.org/" target="_blank" rel="noopener noreferrer">TMDB</a> API를 사용하지만, TMDB와 공식적으로 연결되어 있지 않습니다.</p>
        <p>본 프로젝트는 2025 강원대학교 컴퓨터공학과 캡스톤디자인2의 일환으로 제작되었습니다.</p>
    </footer>
</div>
</body>
</html>