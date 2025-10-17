<?php
session_start();
include "php_settings/db_connect.inc";
$lg=mysqli_query($db, "select * from p_members where id='$_SESSION[id]'");
if($lg!=1 or $_SESSION[logined]!=1)
{
	session_destroy();
}
?>
<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>영화정보 사이트, 무비온</title>
    <link rel="icon" href="assets/imgs/logo.svg" type="image/x-icon">
    <link rel="stylesheet" href="css/style.css">
    <script src="script/main.js" type="module"></script>

</head>

<body>
    <div class="modalbox" id="modalbox">
        <div class="modal">
            <img class="modalexit" src="assets/imgs/exit.svg" alt="나가기 버튼">
            <img class="bookmark" src="assets/imgs/bookmark_before.svg" alt="북마크버튼">
            <div class="modal_contents">
            </div>
        </div>
    </div>
    <div class="backdesign" id="backdesign"></div>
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
        <main class="main" id="main">
            <div class="banner" id="banner">
                <div class="videowrap">
                    <video autoplay muted loop playsinline src="assets/video/banner_video.mp4"></video>
                    <div class="inner-blur"></div>
                </div>
                <div class="letter">
                    <p class="sentence">새로운 영화는 신선함을 주고<br>오래된 영화는 향수를 준다</p>
                    <span class="author">이음 제작팀</span>
                </div>
            </div>
            <h2 class="globalrankingtitle" id="globalrankingtitle">전 세계 인기 순위 Top 20</h2>
            <article class="article" id="datainput">

            </article>
        </main>
        <footer class="footer">
            <p>&copy; 2025 이음(조창희, 설유준, 안영준)</p>
            <p>본 홈페이지는 <a href="https://www.themoviedb.org/" target="_blank" rel="noopener noreferrer">TMDB</a> API를
                사용하지만, TMDB와 공식적으로 연결되어 있지 않습니다.</p>
            <p>본 프로젝트는 2025 강원대학교 컴퓨터공학과 캡스톤디자인2의 일환으로 제작되었습니다.</p>
        </footer>
    </div>
</body>

</html>