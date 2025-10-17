<script>alert('회원가입이 완료되었습니다!')</script>
<?php
session_start();
include "php_settings/db_connect.inc";
$lg=mysqli_query($db, "select * from p_members where id='$_SESSION[id]'");
if($lg!=1 or $_SESSION[logined]!=1)
{
	session_destroy();
}
if(isset($_SESSION['id']))
{
    echo "<script>
            alert('이미 로그인되어 있습니다.');
            window.location.href = '/';
          </script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>로그인 | 무비온</title>
    <link rel="icon" href="assets/imgs/logo.svg" type="image/x-icon" />
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="movie.css" />
    <link rel="stylesheet" href="login.css" />
    <script src="script/main.js" type="module"></script>
</head>
<body>
<div class="contents">
    <!-- 공통 네비바 -->
    <div class="top" style="width:100%; display:flex; justify-content:right; padding:5px;">
        <a href="/login.php">로그인</a>&nbsp;
        <a href="/join.php">회원가입</a>
    </div>

    <header class="header">
        <h1 class="logo">
            <a href="/">
                <img class="logoicon" src="assets/imgs/logo.svg" alt="로고">&nbsp;
                무비<span>온</span>
            </a>
        </h1>
        <div class="searchbox">
            <form id="form">
                <input type="text" id="search" name="query" placeholder="어떤 영화를 찾으세요?" autocomplete="off">
                <button type="submit" id="searchbtn"><img src="./assets/imgs/search_icon.svg" alt="검색"></button>
            </form>
        </div>
    </header>

    <!-- 공통 네비바 -->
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

    <!-- 로그인 페이지 내용 -->
    <main class="login_main">
        <article>
            <div class="login_form">
                <h2>로그인</h2>
                <form method="POST" action="login_logic.php">
                    <div class="form_group">
                        <label for="id">아이디</label>
                        <input type="text" id="pw" name="id" placeholder="아이디를 입력하세요" required>
                    </div>
                    <div class="form_group">
                        <label for="pw">비밀번호</label>
                        <input type="password" id="pw" name="pw" placeholder="비밀번호를 입력하세요" required>
                    </div>
                    <button type="submit" class="login_btn">로그인</button>
                    <div class="signup_link">
                        <p>계정이 없으신가요? <a href="/join.php">회원가입</a></p>
                    </div>
                </form>
            </div>
        </article>
    </main>

    <!-- 공통 푸터 -->
    <footer class="footer">
        <p>&copy; 2025 강원대 FE_조창희</p>
        <p>본 홈페이지는 <a href="https://www.themoviedb.org/" target="_blank" rel="noopener noreferrer">TMDB</a> API를 사용하지만, TMDB와 공식적으로 연결되어 있지 않습니다.</p>
        <p>본 프로젝트는 카카오테크캠퍼스 3기 1단계 과제1 수행을 위해 제작되었습니다.</p>
    </footer>
</div>
</body>
</html>
