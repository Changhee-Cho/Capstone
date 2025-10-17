<?php
session_start();
// ⭐ API 키를 가져오기 위해 설정 파일을 포함합니다.
// 이 파일 안에 'define('TMDB_API_KEY', '여기에_실제_API_키');' 와 같이 정의되어 있어야 합니다.
include "php_settings/tmdb_config.php";
$apiKey = TMDB_API_KEY;

// URL에 'query' 파라미터가 없거나 비어있으면 메인 페이지로 돌려보냅니다.
if (!isset($_GET['query']) || empty(trim($_GET['query']))) {
    header('Location: /'); // 메인 페이지 주소
    exit;
}

// XSS 공격 방지를 위해 htmlspecialchars 함수로 검색어를 안전하게 처리합니다.
$searchQuery = htmlspecialchars($_GET['query']);
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>"<?= $searchQuery ?>" 검색 결과 - 무비온</title>
    <link rel="icon" href="assets/imgs/logo.svg" type="image/x-icon">
    <link rel="stylesheet" href="css/style.css">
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

        <main class="main" id="main">
            <h2 class="globalrankingtitle" id="globalrankingtitle">검색 결과</h2>
            <article class="article" id="datainput">
                <p>검색 결과를 불러오는 중입니다...</p>
            </article>
        </main>

        <footer class="footer">
            <p>&copy; 2025 이음(조창희, 설유준, 안영준)</p>
            <p>본 홈페이지는 <a href="https://www.themoviedb.org/" target="_blank" rel="noopener noreferrer">TMDB</a> API를 사용하지만, TMDB와 공식적으로 연결되어 있지 않습니다.</p>
            <p>본 프로젝트는 2025 강원대학교 컴퓨터공학과 캡스톤디자인2의 일환으로 제작되었습니다.</p>
        </footer>
    </div>

    <script type="module">
        // PHP로부터 API 키와 검색어를 안전하게 받아옵니다.
        const TMDB_API_KEY = '<?= $apiKey ?>';
        const query = '<?= addslashes($searchQuery) ?>';
        const baseURL = 'https://api.themoviedb.org/3/';

        /**
         * 1. 영화 검색 데이터를 서버에 요청하는 함수 (api.js의 역할)
         */
        async function searchMovies(searchQuery) {
            const url = `${baseURL}search/movie?api_key=${TMDB_API_KEY}&language=ko-KR&query=${encodeURIComponent(searchQuery)}`;
            try {
                const res = await fetch(url);
                if (!res.ok) { // 통신 실패 시 에러 발생
                    throw new Error(`API 요청 실패: ${res.status}`);
                }
                const data = await res.json();
                return data.results; // 영화 목록 배열만 반환
            } catch (error) {
                console.error('영화 데이터를 가져오는 중 오류 발생:', error);
                // 에러가 발생하면 빈 배열을 반환하여 아래에서 처리하도록 함
                return [];
            }
        }

        /**
         * 2. 받아온 데이터로 화면을 그려주는 함수 (ui.js의 역할)
         */
        function renderSearchResults(data) {
            const datainput = document.getElementById("datainput");
            datainput.innerHTML = ''; // 이전 내용 삭제

            if (data.length > 0) {
                data.forEach(movie => {
                    const item = document.createElement('div');
                    item.className = 'item';

                    const posterImg = movie.poster_path
                        ? `https://image.tmdb.org/t/p/w400${movie.poster_path}`
                        : 'assets/imgs/noPoster.PNG'; // 기본 포스터 이미지
                    const overview = movie.overview || '- 소개 글이 없습니다. -';

                    item.innerHTML = `
                        <img src="${posterImg}" alt="${movie.title} 포스터">
                        <h3>${movie.title}</h3>
                        <h4>평점: ${movie.vote_average.toFixed(1)}</h4>
                        <h5>${overview}</h5>
                    `;

                    // 각 영화 아이템에 클릭 이벤트 추가
                    item.addEventListener('click', () => {
                        window.location.href = `movie.php?movieid=${movie.id}`;
                    });

                    datainput.appendChild(item);
                });
            } else {
                // 검색 결과가 없을 때 표시할 내용
                datainput.innerHTML = `
                    <div class="resultnotice">
                        <img src="assets/imgs/notfound.svg" alt="not found">
                        <p>검색 결과가 없습니다!</p>
                    </div>
                `;
            }
        }

        /**
         * 3. 페이지가 열리면 위 함수들을 순서대로 실행하는 메인 로직
         */
        async function displayResults() {
            // 1. 영화 데이터 요청 (결과를 movies 변수에 저장)
            const movies = await searchMovies(query);
            // 2. 받아온 데이터로 화면 그리기
            renderSearchResults(movies);
        }

        // 페이지 로드 시 메인 로직 실행
        displayResults();
    </script>
</body>
</html>