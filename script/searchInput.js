import { searchMovies } from './api.js';
import { renderSearchResults } from './ui.js';

let debounceTimer;

export function setupSearchForm() {
    const form = document.getElementById('form');
    const input = document.getElementById('search');
    const backdesign = document.getElementById('backdesign1') || document.getElementById('backdesign');
    const banner = document.getElementById('banner');
    const title = document.getElementById('globalrankingtitle');
    const main = document.getElementById('main') || document.querySelector('.movie_main');

    if (!form || !input) return;

    async function handleSearch(query) {
        try {
            const data = await searchMovies(query);
            if (!data || !data.results) {
                alert("검색 결과를 불러올 수 없습니다.");
                return;
            }
            if (main) {
                main.innerHTML = '';
                renderSearchResults(data);
            }
        } catch (err) {
            console.error(err);
            alert("검색 중 오류가 발생했습니다.");
        }
    }

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        input.blur();
        const query = input.value.trim();
        if (!query) return;

        if (backdesign) backdesign.style.display = 'none';
        if (banner) banner.style.display = 'none';
        if (title) title.innerText = '검색 결과';

        await handleSearch(query);
    });

    input.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        const query = input.value.trim();
        if (!query) return;

        if (backdesign) backdesign.style.display = 'none';
        if (banner) banner.style.display = 'none';
        if (title) title.innerText = '검색 결과';

        debounceTimer = setTimeout(() => handleSearch(query), 500);
    });
}
