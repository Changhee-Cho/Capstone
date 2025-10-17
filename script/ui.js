export function renderSearchResults(data) {
    const datainput = document.getElementById("datainput");
    datainput.innerHTML = '';

    const movies = data.results || [];

    if (movies.length > 0) {
        movies.forEach(movie => {
            const item = document.createElement('div');
            item.className = 'item';
            item.id = movie.id;

            const posterImg = movie.poster_path
                ? `https://image.tmdb.org/t/p/w400${movie.poster_path}`
                : 'assets/imgs/noPoster.PNG';
            const overview = movie.overview || '-소개 글이 없습니다.-';

            item.innerHTML = `
                <img src="${posterImg}" alt="영화 포스터">
                <h3>${movie.title}</h3>
                <h4>평점: ${movie.vote_average}</h4>
                <h5>${overview}</h5>
            `;

            item.addEventListener('click', () => {
                window.location.href = `movie.php?movieid=${movie.id}`;
            });

            datainput.appendChild(item);
        });
    } else {
        datainput.innerHTML = `
            <div class="resultnotice">
                <img src="assets/imgs/notfound.svg" alt="not found">
                <p>검색 결과가 없습니다!</p>
            </div>
        `;
    }
}

export function renderPopularMovies(data) {
    const datainput = document.getElementById("datainput");
    datainput.innerHTML = '';
    let count = 0;

    const movies = data.results || [];

    movies.forEach(movie => {
        count++;
        const item = document.createElement('div');
        item.className = 'item';
        item.id = movie.id;

        const posterImg = movie.poster_path
            ? `https://image.tmdb.org/t/p/w400${movie.poster_path}`
            : 'assets/imgs/noPoster.PNG';
        const movieOverview = movie.overview || '-한글로 된 줄거리가 없습니다.-';

        item.innerHTML = `
            <img src="${posterImg}" alt="영화 포스터">
            <h3>${movie.title}</h3>
            <h4>평점: ${movie.vote_average}</h4>
            <h5 id='overview'>${movieOverview}</h5>
            <p class="rank">#${count}</p>
        `;

        item.addEventListener('click', () => {
            window.location.href = `/movie.php?movieid=${movie.id}`;
        });

        datainput.appendChild(item);
    });
}
