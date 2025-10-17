<?php
session_start();
include "php_settings/db_connect.inc";
include "php_settings/tmdb_config.php";
$movie = null;

if (!isset($_GET['movieid']) || empty($_GET['movieid'])) {
    echo "<script>alert('영화 정보를 불러올 수 없습니다.'); window.location.href = '/';</script>";
    exit;
}

$movieid = intval($_GET['movieid']);
$apiKey = TMDB_API_KEY;
$url = "https://api.themoviedb.org/3/movie/{$movieid}?api_key={$apiKey}&language=ko-KR";

$response = @file_get_contents($url);
if ($response !== false) {
    $movie = json_decode($response, true);
}

if (!$movie || isset($movie['status_code'])) {
    echo "<script>alert('영화 정보를 불러올 수 없습니다.'); window.location.href = '/';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>영화정보 사이트, 무비온</title>
    <link rel="icon" href="assets/imgs/logo.svg" type="image/x-icon" />
    <link rel="stylesheet" href="css/style.css" />
    <script src="script/main.js" type="module"></script>
    <style>
        .nav ul { display: flex; gap: 10px; padding: 0; margin: 0; list-style: none; }
        .nav ul li a { text-decoration: none; color: #333; }

        .movie_main { width: 100%; display: flex; flex-direction: column; align-items: center; }
        article { width:95%; padding: 20px; flex-direction: column; }
        .title { margin-bottom: 10px; width: 100%; display: flex; align-items: baseline; align-items: center; justify-content: space-between; }
        .title-text { display: flex; }
        h1{ font-size:1.8rem; }

        .movieinfo { width: 100%; display: flex; }
        .left { width: 340px; }
        .left > img { width: 100%; }
        .movieextrainfo { width: 100%; }
        .info { width: 100%; display: flex; }
        .info > h4 { color: orange; width: 70px; text-align: justify; }

        .movie-overview-container { margin-top: 20px; padding-top: 20px; border-top: 1px solid #eaeaea; }
        .movie-overview-container h4 { font-size: 1.1rem; color: darkorange; margin-bottom: 10px; }
        .overview-text { font-size: 0.9rem; line-height: 1.6; color: #555; max-height: 250px; overflow-y: auto; padding-right: 10px; }
        .overview-text::-webkit-scrollbar { width: 5px; }
        .overview-text::-webkit-scrollbar-thumb { background-color: #ccc; border-radius: 5px; }

.right {
    flex: 1;
    padding: 0px 10px;
    display: flex;
    flex-direction: column;
}

.snsbox {
    width: 100%;
    flex: 1;
    background-color: rgb(243, 243, 243);
    border-radius: 10px;
    display: flex;
    flex-direction: column;
    padding: 15px;
    border: 1px solid lightgrey;
    overflow-y: auto;
    max-height: 1000px; /* 이 값은 필요에 따라 조정 가능 */
}


        .no-posts-container { display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 80px 20px; min-height: 350px; flex: 1; border-radius: 16px; background: linear-gradient(145deg, #fefefe, #f5f5f5); box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05); transition: all 0.3s ease; }
        .no-posts-container:hover { transform: translateY(-4px); box-shadow: 0 6px 14px rgba(0, 0, 0, 0.1); }
        .no-posts-icon { width: 90px; height: 90px; opacity: 0.7; margin-bottom: 20px; }
        .no-posts-container h4 { font-size: 1.4rem; color: #333; margin-bottom: 10px; font-weight: 600; }
        .no-posts-container p { color: #666; font-size: 1rem; line-height: 1.5; }
        .no-posts-btn { margin-top: 25px; background-color: darkorange; color: #fff; border: none; border-radius: 8px; padding: 10px 20px; font-size: 0.95rem; cursor: pointer; transition: background 0.3s; }
        .no-posts-btn:hover { background-color: #ff9b24; }

        .message { width: 100%; background-color: white; display: flex; flex-direction: column; margin-bottom: 15px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 10px; }
        .head { width: 100%; }
        .author { margin-left: 10px; padding: 5px; display: flex; align-items: center; }
        .author_info{ margin-left:10px; display:flex; flex-direction: column; }
        .author > img{ width:30px; height:30px; }
        .author h5 { font-size: 0.875rem; }
        .author span { font-size: 0.7rem; }
        .msg_body{ width:100%; }
        .imgbox{ width:100%; }
        .imgbox >img{ width:100%; }
        .msg_body .msg{ width:100%; padding:10px; font-size:1.1rem; }
        .task{ font-size:0.825rem; padding:10px; color:darkblue; }

        .commentbox { width: 100%; padding: 10px; border-top: 1px solid lightgrey; display: flex; flex-direction: column; gap: 10px; }
        .comments { width: 100%; display: flex; flex-direction: column; gap: 5px; }
        .comment_item { padding: 5px 10px; border-bottom: 1px solid #eee; font-size: 0.875rem; display: flex; align-items: center; }
        .comment_item .delete-btn { color: red; font-size: 0.875rem; text-decoration: none; margin-left: auto; cursor: pointer; }
        .comment_item .delete-btn:hover { color: darkred; }

        .commentbox form { display: flex; width: 100%; gap: 8px; }
        .commentbox input { flex: 1; padding: 5px 10px; border: 1px solid #ddd; border-radius: 20px; outline: none; font-size: 0.875rem; }
        .commentbox button { border: none; background: none; font-weight: bold; color: #3399ff; font-size: 0.875rem; cursor: pointer; transition: color 0.2s; }
        .commentbox button:disabled { color: #a0cfff; cursor: default; }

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

    <main class="movie_main" id="main">
        <article>
            <div class="title">
                <div class="titlebox" style="width:100%; display:flex; align-items:flex-end;">
                    <h1 style="margin:0;"><?= htmlspecialchars($movie['title']) ?></h1>
                    <span style="margin-left:5px; color:grey;"><?= htmlspecialchars($movie['original_title']) ?></span>
                </div>
                <?php if (isset($_SESSION['id'])): ?>
                    <a href="write.php?movieid=<?= urlencode($movieid) ?>" style="display:flex;align-items:center;margin-right:5px;"><img src="assets/chat_icon.png" alt="글쓰기"></a>
                <?php endif; ?>
            </div>
            <div class="movieinfo">
                <div class="left">
                    <img class="modalposter" src="<?= 'https://image.tmdb.org/t/p/w400'.($movie['poster_path'] ?? '') ?>" alt="영화 포스터" />
                    <div class="movieextrainfo">
                        <div class="info"><h4>원제</h4><span><?= htmlspecialchars($movie['original_title']) ?></span></div>
                        <div class="info"><h4>언어</h4><span><?= htmlspecialchars($movie['original_language']) ?></span></div>
                        <div class="info"><h4>평점</h4><span><?= htmlspecialchars($movie['vote_average']) ?></span></div>
                        <div class="info"><h4>인기도</h4><span><?= htmlspecialchars($movie['popularity']) ?></span></div>
                        <div class="info"><h4>평가자 수</h4><span><?= htmlspecialchars($movie['vote_count']) ?></span></div>
                    </div>
                    <div class="movie-overview-container">
                        <h4>줄거리</h4>
                        <p class="overview-text">
                            <?= !empty($movie['overview']) ? nl2br(htmlspecialchars($movie['overview'])) : '줄거리 정보가 없습니다.' ?>
                        </p>
                    </div>
                </div>
                <div class="right">
                <?php
                $sql = "SELECT * FROM p_mainboard WHERE movie_id = {$movieid} ORDER BY num DESC";
                $result = mysqli_query($db, $sql);
                if (mysqli_num_rows($result) === 0) {
                    echo '
                        <div class="no-posts-container">
                            <h4>아직 작성된 감상평이 없습니다.</h4>
                            <p>이 영화에 대한 첫 번째 감상을 남겨보세요.<br>당신의 이야기가 첫 페이지가 됩니다.</p>';
                    if (isset($_SESSION['id'])) {
                        echo '<button class="no-posts-btn" onclick="location.href=\'write.php?movieid=' . $movieid . '\'">글 남기기</button>';
                    } else {
                        echo '<button class="no-posts-btn" onclick="location.href=\'login.php\'">로그인하고 글 남기기</button>';
                    }
                    echo '</div>';
                } else {
                    echo '<div class="snsbox">';
                    while ($row = mysqli_fetch_assoc($result)) {
                        $comm_result = mysqli_query($db, "SELECT * FROM p_main_comment WHERE place_num={$row['num']} ORDER BY num ASC");
                        $comment = nl2br(htmlspecialchars($row['content']));
                        echo '<div class="message" id="' . $row['num'] . '">';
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
                                    <a style="color:blue" href="rewrite.php?it=' . $row['num'] . '&movieid=' . $movieid . '">수정</a>
                                    <a style="color:red" href="remove.php?it=' . $row['num'] . '&movieid=' . $movieid . '">삭제</a>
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
                                    echo ' <a href="comment_remove.php?it=' . $c['num'] . '&movieid=' . $movieid . '" class="delete-btn">×</a>';
                                }
                                echo '</div>';
                            }
                        } else {
                            echo '<div class="comment_item">댓글이 없습니다.</div>';
                        }
                        echo '</div>';
                        echo '<form method="post" action="comment.php">';
                        echo '  <input type="text" name="commented" class="commentInput" placeholder="' . (isset($_SESSION['id']) ? '댓글 달기' : '로그인이 필요합니다.') . '" ' . (isset($_SESSION['id']) ? '' : 'disabled') . ' required>';
                        echo '  <input type="hidden" name="post_id" value="' . $row['num'] . '">';
                        echo '  <input type="hidden" name="movieid" value="' . $movieid . '">';
                        echo '  <button type="submit" ' . (isset($_SESSION['id']) ? '' : 'disabled') . ' data-name="comment">게시</button>';
                        echo '</form>';
                        echo '</div>';
                        echo '</div>';
                    }
                    echo '</div>';
                }
                ?>
                </div>
            </div>
        </article>
    </main>

    <footer class="footer">
        <p>&copy; 2025 이음(조창희, 설유준, 안영준)</p>
        <p>본 홈페이지는 <a href="https://www.themoviedb.org/" target="_blank" rel="noopener noreferrer">TMDB</a> API를 사용하지만, TMDB와 공식적으로 연결되어 있지 않습니다.</p>
        <p>본 프로젝트는 2025 강원대학교 컴퓨터공학과 캡스톤디자인2의 일환으로 제작되었습니다.</p>
    </footer>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll('.commentbox').forEach(box => {
        const input = box.querySelector('.commentInput');
        const btn = box.querySelector('button[type="submit"]');
        if (!input || !btn) return;
        btn.disabled = input.value.trim() === '';
        input.addEventListener('input', () => {
            btn.disabled = input.value.trim() === '';
        });
    });
});
</script>
</body>
</html>