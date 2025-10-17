import { setupSearchForm } from './searchInputInMovie.js';
import { loadPopularMovies } from './popularMovies.js';
import { setupBookmarkView } from './bookmark.js';

document.addEventListener('DOMContentLoaded', () => {
    setupSearchForm();
    loadPopularMovies();
    setupBookmarkView();
});