<?php
session_start();
include "php_settings/db_connect.inc";
$lg = mysqli_query($db, "SELECT * FROM p_members WHERE id='$_SESSION[id]'");
if ($lg != 1 || $_SESSION['logined'] != 1) {
    session_destroy();
}
if (isset($_SESSION['id'])) {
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
    <title>회원가입 | 무비온</title>
    <link rel="icon" href="assets/imgs/logo.svg" type="image/x-icon" />
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="movie.css" />
    <link rel="stylesheet" href="login.css" />
    <script src="script/main.js" type="module"></script>
    <style>
        /* 버튼 기본 스타일 */
        #submitBtn {
            background-color: #d3d3d3;  /* 기본 회색 */
            color: #555;
            cursor: not-allowed;  /* 비활성화 상태에서 커서 모양 변경 */
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 5px;
            transition: background-color 0.3s ease, cursor 0.3s ease;
        }

        /* 버튼 활성화 시 스타일 */
        #submitBtn:enabled {
            background-color: #3498db;  /* 파란색 */
            color: white;
            cursor: pointer;
        }

        #submitBtn:enabled:hover {
            background-color: #2980b9;  /* 호버 시 조금 더 진한 파란색 */
        }
    </style>
    <script>
        let isIdAvailable = false; // 아이디 중복 확인 상태 변수

        // 아이디 중복 확인 함수
        function checkDuplicateId() {
            var id = document.getElementById("id").value;
            if (id === "") {
                alert("아이디를 입력해주세요.");
                return;
            }

            var xhr = new XMLHttpRequest();
            xhr.open("POST", "check_id.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    var response = xhr.responseText.trim();
                    if (response === "exists") {
                        alert("이미 존재하는 아이디입니다.");
                        isIdAvailable = false;  // 중복된 아이디일 경우 false로 설정
                    } else if (response === "available") {
                        alert("사용 가능한 아이디입니다.");
                        isIdAvailable = true;   // 사용 가능한 아이디일 경우 true로 설정
                        document.getElementById("id").disabled = true;  // 아이디 입력 필드를 비활성화
                        document.getElementById("idCheckBtn").disabled = true;  // 중복 확인 버튼 비활성화

                        // 중복 체크 성공 시 hidden input에 값 설정
                        document.getElementById("hiddenId").value = document.getElementById("id").value;
                    } else {
                        alert("아이디 확인 중 오류가 발생했습니다.");
                        isIdAvailable = false;  // 오류 발생 시 false로 설정
                    }
                    checkAllFields(); // 모든 필드 체크
                }
            };
            xhr.send("id=" + id);
        }

        // 입력이 모두 완료되었는지 확인하는 함수
        function checkAllFields() {
            var id = document.getElementById("id").value;
            var pw = document.getElementById("pw").value;
            var name = document.getElementById("name").value;
            var email = document.getElementById("email").value;

            // 모든 필드가 입력되었고, 아이디가 유효하면 버튼을 활성화
            if (id !== "" && pw !== "" && name !== "" && email !== "" && isIdAvailable) {
                document.getElementById("submitBtn").disabled = false; // 모든 필드가 입력되면 버튼 활성화
            } else {
                document.getElementById("submitBtn").disabled = true; // 입력이 안 되면 버튼 비활성화
            }
        }

        // 회원가입 버튼 클릭 시 체크
        function validateForm(event) {
            var id = document.getElementById("id").value;
            var pw = document.getElementById("pw").value;
            var name = document.getElementById("name").value;
            var email = document.getElementById("email").value;

            // 모든 입력 필드가 채워졌는지 확인
            if (id === "" || pw === "" || name === "" || email === "") {
                alert("회원 정보를 다 입력해 주세요.");
                event.preventDefault(); // 폼 제출 방지
            }
        }
    </script>
</head>
<body>
<div class="contents">
    <div class="top" style="width:100%; display:flex; justify-content:right; padding:5px; height:15px;">
        <a href="/login.php">로그인</a>&nbsp;
        <a href="/join.php">회원가입</a>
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

    <!-- 회원가입 페이지 내용 -->
    <main class="login_main">
        <article>
            <div class="login_form">
                <h2>회원가입</h2>
                <form method="POST" action="join_logic.php" onsubmit="validateForm(event)">
                    <div class="form_group">
                        <label for="id">아이디</label>
                        <div class="input-wrapper">
                            <input type="text" id="id" name="id" placeholder="아이디를 입력하세요" required oninput="checkAllFields()">
                            <button type="button" id="idCheckBtn" onclick="checkDuplicateId()" class="btn-check" style="padding:5px; outline: none; background-color:lightgrey; color:black; cursor:pointer; border:none; margin-top:5px; border-radius:4px; font-size:12px;">아이디 중복 확인</button>
                        </div>
                    </div>
                    <div class="form_group">
                        <label for="pw">비밀번호</label>
                        <input type="password" id="pw" name="pw" placeholder="비밀번호를 입력하세요" required oninput="checkAllFields()">
                    </div>
                    <div class="form_group">
                        <label for="name">이름</label>
                        <input type="text" id="name" name="name" placeholder="이름을 입력하세요" required oninput="checkAllFields()">
                    </div>
                    <div class="form_group">
                        <label for="email">이메일 주소</label>
                        <input type="email" id="email" name="email" placeholder="이메일을 입력하세요" required oninput="checkAllFields()">
                    </div>

                    <!-- Hidden input 추가 -->
                    <input type="hidden" id="hiddenId" name="hiddenId" value="">

                    <button type="submit" id="submitBtn" class="login_btn" disabled>회원가입</button>
                    <div class="signup_link">
                        <p>이미 계정이 있으신가요? <a href="/login.php">로그인</a></p>
                    </div>
                </form>
            </div>
        </article>
    </main>
    <!-- 공통 푸터 -->
    <footer class="footer">
        <p>&copy; 2025 이음(조창희, 설유준, 안영준)</p>
        <p>본 홈페이지는 <a href="https://www.themoviedb.org/" target="_blank" rel="noopener noreferrer">TMDB</a> API를
            사용하지만, TMDB와 공식적으로 연결되어 있지 않습니다.</p>
        <p>본 프로젝트는 2025 강원대학교 컴퓨터공학과 캡스톤디자인2의 일환으로 제작되었습니다.</p>
    </footer>
</div>
</body>
</html>
