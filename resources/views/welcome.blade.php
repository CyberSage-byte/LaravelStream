@include('partials.header')

    <div class="flex">

        <aside class="w-64 bg-gray-900 bg-opacity-60 backdrop-blur-sm border-r border-gray-700 min-h-screen sticky top-16 hidden lg:block">
            <div class="p-6">

                <div class="mb-8">
                    <h3 class="text-gray-400 text-xs font-semibold uppercase tracking-wider mb-4">{{ __('app.quick_browse') }}</h3>
                    <nav class="space-y-2">
                        @foreach([
                            ['Marvel',       'bg-red-500'],
                            ['Star Wars',    'bg-blue-500'],
                            ['Harry Potter', 'bg-yellow-500'],
                            ['Disney',       'bg-purple-500'],
                            ['Batman',       'bg-green-500'],
                        ] as [$label, $dot])
                            <button onclick="browseByKeyword('{{ $label }}')"
                                    class="sidebar-link w-full text-left flex items-center space-x-3 px-4 py-3 text-gray-300 rounded-lg cursor-pointer">
                                <span class="w-2 h-2 {{ $dot }} rounded-full"></span>
                                <span>{{ $label }}</span>
                            </button>
                        @endforeach
                    </nav>
                </div>

            </div>
        </aside>

        <main class="flex-1 p-6">
            <div class="max-w-6xl mx-auto">

                <div class="bg-gray-800 bg-opacity-60 backdrop-blur-sm rounded-2xl shadow-2xl p-8 border border-gray-700 mb-8">
                    <div class="text-center mb-8">
                        <h1 class="text-4xl font-bold text-white">{{ __('app.movie_search') }}</h1>
                        <p class="text-gray-400 mt-2">{{ __('app.search_desc') }}</p>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-gray-300 text-sm font-semibold mb-2">{{ __('app.movie_title') }}</label>
                            <input type="text" id="movie-search-box"
                                placeholder="e.g. Batman, Inception"
                                class="w-full bg-gray-700 bg-opacity-50 border border-gray-600 rounded-xl px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 transition">
                        </div>

                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-300 text-sm font-semibold mb-2">{{ __('app.year') }}</label>
                                <input type="number" id="year-filter"
                                    placeholder="e.g. 2010" min="1900" max="2025"
                                    class="w-full bg-gray-700 bg-opacity-50 border border-gray-600 rounded-xl px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 transition">
                            </div>
                            <div>
                                <label class="block text-gray-300 text-sm font-semibold mb-2">{{ __('app.genre') }}</label>
                                <select id="genre-filter"
                                        class="w-full bg-gray-700 bg-opacity-50 border border-gray-600 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition">
                                    <option value="">{{ __('app.all_genres') }}</option>
                                    @foreach(['Action','Adventure','Animation','Comedy','Crime','Drama','Fantasy','Horror','Mystery','Romance'] as $genre)
                                        <option value="{{ $genre }}">{{ $genre }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <button onclick="searchMovies()"
                                class="w-full bg-gradient-to-r from-purple-600 to-purple-700 text-white px-6 py-4 rounded-xl font-semibold hover:from-purple-700 hover:to-purple-800 transition shadow-lg text-lg cursor-pointer">
                            {{ __('app.search_movies') }}
                        </button>
                        <button onclick="resetSearch()"
                                class="w-full bg-gray-700 text-white px-6 py-3 rounded-xl font-semibold hover:bg-gray-600 transition cursor-pointer">
                            {{ __('app.reset') }}
                        </button>
                    </div>
                </div>

                <div id="results-section">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl font-bold text-white">
                            <span id="section-title">{{ __('app.popular_movies') }}</span>
                        </h2>
                        <span id="results-count" class="text-gray-400 text-sm"></span>
                    </div>

                    <div id="movies-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8"></div>

                    <div id="scroll-loading" class="text-center py-8 hidden">
                        <div class="inline-block animate-spin rounded-full h-10 w-10 border-t-2 border-b-2 border-purple-500"></div>
                        <p class="text-gray-400 mt-3 text-sm">{{ __('app.loading_more') }}</p>
                    </div>

                    <div id="scroll-sentinel" class="h-4"></div>

                    <div id="end-message" class="text-center py-8 hidden">
                        <p class="text-gray-500">{{ __('app.end_message') }}</p>
                    </div>
                </div>

            </div>
        </main>

    </div>

<script>

    const movieSearchBox = document.getElementById('movie-search-box');
    const yearFilter     = document.getElementById('year-filter');
    const genreFilter    = document.getElementById('genre-filter');
    const moviesGrid     = document.getElementById('movies-grid');
    const resultsCount   = document.getElementById('results-count');
    const sectionTitle   = document.getElementById('section-title');
    const scrollLoading  = document.getElementById('scroll-loading');
    const scrollSentinel = document.getElementById('scroll-sentinel');
    const endMessage     = document.getElementById('end-message');


    let moviesData    = [];
    let currentPage   = 1;
    let currentKeyword = 'movie';
    let currentYear   = '';
    let currentGenre  = '';
    let totalResults  = 0;
    let isLoading     = false;
    let hasMoreData   = true;

    const OMDB_KEY = '30af9115';

    const observer = new IntersectionObserver(entries => {
        if (entries[0].isIntersecting && !isLoading && hasMoreData) {
            loadMoreMovies();
        }
    }, { rootMargin: '0px 0px 200px 0px' });

    observer.observe(scrollSentinel);

    window.addEventListener('load', loadPopularMovies);

    async function loadPopularMovies() {
        resetState();
        sectionTitle.textContent = @json(__('app.popular_movies'));
        currentKeyword = 'movie';
        await fetchMovies();
    }

    async function browseByKeyword(keyword) {
        resetState();
        sectionTitle.textContent  = keyword + ' Movies';
        currentKeyword            = keyword;
        currentYear               = '';
        currentGenre              = '';
        movieSearchBox.value      = '';
        yearFilter.value          = '';
        genreFilter.value         = '';
        await fetchMovies();
    }

    async function searchMovies() {
        const keyword  = movieSearchBox.value.trim();
        currentKeyword = keyword || 'movie';
        currentYear    = yearFilter.value.trim();
        currentGenre   = genreFilter.value;

        if (keyword)           sectionTitle.textContent = `Results for "${keyword}"`;
        else if (currentYear)  sectionTitle.textContent = `Movies from ${currentYear}`;
        else if (currentGenre) sectionTitle.textContent = `${currentGenre} Movies`;
        else                   sectionTitle.textContent = 'All Movies';

        moviesGrid.innerHTML = `
            <div class="col-span-full text-center py-12">
                <div class="inline-block animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-purple-500"></div>
                <p class="text-gray-400 mt-4">${@json(__('app.searching'))}</p>
            </div>`;

        await fetchMovies();
    }

    async function loadMoreMovies() {
        if (isLoading || !hasMoreData) return;
        currentPage++;
        await fetchMovies(true);
    }

    function resetSearch() {
        movieSearchBox.value = '';
        yearFilter.value     = '';
        genreFilter.value    = '';
        loadPopularMovies();
    }

    async function fetchMovies(isAppend = false) {
        if (isLoading) return;
        isLoading = true;

        if (isAppend) scrollLoading.classList.remove('hidden');

        try {
            let url = `https://www.omdbapi.com/?s=${encodeURIComponent(currentKeyword)}&page=${currentPage}&apikey=${OMDB_KEY}`;
            if (currentYear.length === 4) url += `&y=${currentYear}`;

            const res  = await fetch(url);
            const data = await res.json();

            if (data.Response === 'True') {
                totalResults    = parseInt(data.totalResults);
                let newMovies   = data.Search;

                if (currentGenre) newMovies = await filterByGenre(newMovies, currentGenre);

                if (isAppend) {
                    moviesData = [...moviesData, ...newMovies];
                    appendMovieCards(newMovies);
                } else {
                    moviesData = newMovies;
                    renderAllMovieCards(newMovies);
                }

                resultsCount.textContent = `${moviesData.length} of ${totalResults} results`;
                hasMoreData = !(currentPage * 10 >= totalResults || data.Search.length < 10);
                endMessage.classList.toggle('hidden', hasMoreData);

            } else {
                if (!isAppend) {
                    moviesGrid.innerHTML = `
                        <div class="col-span-full text-center py-12">
                            <p class="text-gray-400 text-lg">${@json(__('app.no_movies'))}</p>
                            <p class="text-gray-500 text-sm mt-2">${@json(__('app.try_different'))}</p>
                        </div>`;
                    resultsCount.textContent = '0 results';
                }
                hasMoreData = false;
                endMessage.classList.remove('hidden');
            }

        } catch (e) {
            console.error(e);
            if (!isAppend) {
                moviesGrid.innerHTML = `
                    <div class="col-span-full text-center py-12">
                        <p class="text-red-400 text-lg">❌ Error loading movies</p>
                    </div>`;
            }
            hasMoreData = false;
        } finally {
            isLoading = false;
            scrollLoading.classList.add('hidden');
        }
    }

    async function filterByGenre(movies, genre) {
        const detailed = await Promise.all(
            movies.map(m => fetch(`https://www.omdbapi.com/?i=${m.imdbID}&apikey=${OMDB_KEY}`).then(r => r.json()))
        );
        return detailed
            .filter(m => m.Genre && m.Genre.includes(genre))
            .map(m => ({ Title: m.Title, Year: m.Year, imdbID: m.imdbID, Poster: m.Poster, Type: m.Type }));
    }

    function renderAllMovieCards(movies) {
        moviesGrid.innerHTML = '';
        if (movies.length === 0) {
            moviesGrid.innerHTML = `
                <div class="col-span-full text-center py-12">
                    <p class="text-gray-400 text-lg">😞 No movies found</p>
                    <p class="text-gray-500 text-sm mt-2">Try different search criteria</p>
                </div>`;
            return;
        }
        movies.forEach(m => moviesGrid.appendChild(createCard(m)));
    }

    function appendMovieCards(movies) {
        movies.forEach(m => moviesGrid.appendChild(createCard(m)));
    }

    function createCard(movie) {
        const poster = (movie.Poster && movie.Poster !== 'N/A')
            ? movie.Poster
            : 'https://via.placeholder.com/300x450?text=No+Image';

        const card = document.createElement('div');
        card.className = 'movie-card bg-gray-800 bg-opacity-60 rounded-xl overflow-hidden cursor-pointer border border-gray-700';
        card.innerHTML = `
            <div class="relative">
                <img src="${poster}" alt="${movie.Title}" loading="lazy"
                     class="w-full h-80 object-cover"
                     onerror="this.src='https://via.placeholder.com/300x450?text=No+Image'">
                <div class="absolute top-2 right-2 bg-purple-600 text-white px-3 py-1 rounded-full text-xs font-semibold">
                    ${movie.Year}
                </div>
            </div>
            <div class="p-4">
                <h3 class="text-white font-bold text-base mb-1 leading-tight"
                    style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                    ${movie.Title}
                </h3>
                <p class="text-gray-400 text-sm capitalize">${movie.Type || 'Movie'}</p>
            </div>`;

        card.onclick = () => window.location.href = `/movie/${movie.imdbID}`;
        return card;
    }

    function resetState() {
        currentPage  = 1;
        moviesData   = [];
        totalResults = 0;
        isLoading    = false;
        hasMoreData  = true;
        endMessage.classList.add('hidden');
        scrollLoading.classList.add('hidden');
        moviesGrid.innerHTML = '';
    }
</script>

</body>
</html>