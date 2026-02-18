@include('partials.header')

    <div class="flex">

        <main class="flex-1 p-6">
            <div class="max-w-5xl mx-auto">

                <div class="mb-6">
                    <a href="javascript:history.back()" 
                       class="inline-flex items-center space-x-2 text-gray-400 hover:text-white transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        <span>{{ __('app.back') }}</span>
                    </a>
                </div>

                <div id="loading-state" class="text-center py-24">
                    <div class="inline-block animate-spin rounded-full h-16 w-16 border-t-2 border-b-2 border-purple-500"></div>
                    <p class="text-gray-400 mt-6 text-lg">{{ __('app.loading_detail') }}</p>
                </div>

                <div id="error-state" class="hidden text-center py-24">
                    <p class="text-red-400 text-2xl mb-4">{{ __('app.not_found') }}</p>
                    <a href="{{ route('welcome') }}" class="text-purple-400 hover:text-purple-300 transition">
                        ← {{ __('app.back') }}
                    </a>
                </div>

                <div id="detail-content" class="hidden fade-in">

                    <div class="bg-gray-800 bg-opacity-60 backdrop-blur-sm rounded-2xl shadow-2xl border border-gray-700 overflow-hidden mb-6">
                        <div class="grid md:grid-cols-3 gap-0">

                            <div class="md:col-span-1">
                                <img 
                                    id="detail-poster"
                                    src="" 
                                    alt="Movie Poster"
                                    loading="lazy"
                                    class="w-full h-full object-cover"
                                    style="min-height: 400px;"
                                    onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/6/65/No-Image-Placeholder.svg'"
                                >
                            </div>

                            <div class="md:col-span-2 p-8 flex flex-col justify-between">
                                <div>

                                    <h1 id="detail-title" class="text-4xl font-bold text-white mb-2"></h1>
                                    
                                    <div id="detail-genres" class="mb-6"></div>

                                    <div class="grid grid-cols-2 gap-4 mb-6">
                                        <div class="bg-gray-700 bg-opacity-40 rounded-xl p-4">
                                            <p class="text-gray-400 text-xs uppercase tracking-wider mb-1">{{ __('app.released') }}</p>
                                            <p id="detail-released" class="text-white font-semibold"></p>
                                        </div>
                                        <div class="bg-gray-700 bg-opacity-40 rounded-xl p-4">
                                            <p class="text-gray-400 text-xs uppercase tracking-wider mb-1">{{ __('app.runtime') }}</p>
                                            <p id="detail-runtime" class="text-white font-semibold"></p>
                                        </div>
                                        <div class="bg-gray-700 bg-opacity-40 rounded-xl p-4">
                                            <p class="text-gray-400 text-xs uppercase tracking-wider mb-1">{{ __('app.director') }}</p>
                                            <p id="detail-director" class="text-white font-semibold"></p>
                                        </div>
                                        <div class="bg-gray-700 bg-opacity-40 rounded-xl p-4">
                                            <p class="text-gray-400 text-xs uppercase tracking-wider mb-1">{{ __('app.country') }}</p>
                                            <p id="detail-country" class="text-white font-semibold"></p>
                                        </div>
                                    </div>

                                    <div class="mb-6">
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="text-gray-400 text-sm">{{ __('app.imdb_rating') }}</span>
                                            <span id="detail-rating" class="text-yellow-400 font-bold text-2xl"></span>
                                        </div>
                                        <div class="rating-bar">
                                            <div id="detail-rating-bar" class="rating-fill" style="width: 0%"></div>
                                        </div>
                                    </div>
                                </div>

                                <button 
                                    id="btn-favorite"
                                    class="w-full bg-gradient-to-r from-red-500 to-pink-500 text-white px-6 py-4 rounded-xl font-bold text-lg hover:from-red-600 hover:to-pink-600 transition shadow-lg">
                                    {{ __('app.add_to_favorite') }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-800 bg-opacity-60 backdrop-blur-sm rounded-2xl shadow-2xl border border-gray-700 p-8 mb-6">
                        <h2 class="text-xl font-bold text-white mb-4">{{ __('app.plot') }}</h2>
                        <p id="detail-plot" class="text-gray-300 leading-relaxed text-lg"></p>
                    </div>

                    <div class="bg-gray-800 bg-opacity-60 backdrop-blur-sm rounded-2xl shadow-2xl border border-gray-700 p-8 mb-6">
                        <h2 class="text-xl font-bold text-white mb-4">{{ __('app.cast_crew') }}</h2>
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-gray-400 text-xs uppercase tracking-wider mb-2">{{ __('app.actors') }}</p>
                                <p id="detail-actors" class="text-white"></p>
                            </div>
                            <div>
                                <p class="text-gray-400 text-xs uppercase tracking-wider mb-2">{{ __('app.writer') }}</p>
                                <p id="detail-writer" class="text-white"></p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-800 bg-opacity-60 backdrop-blur-sm rounded-2xl shadow-2xl border border-gray-700 p-8">
                        <h2 class="text-xl font-bold text-white mb-4">{{ __('app.all_ratings') }}</h2>
                        <div id="detail-all-ratings" class="grid md:grid-cols-3 gap-4"></div>
                    </div>

                </div>
            </div>
        </main>
    </div>

<script>

    const imdbID = "{{ $imdbID }}";

    window.addEventListener('load', () => {
        fetchMovieDetail(imdbID);
    });

    async function fetchMovieDetail(id) {
        try {
            const res  = await fetch(`https://www.omdbapi.com/?i=${id}&apikey=30af9115`);
            const data = await res.json();

            if (data.Response === "True") {
                renderDetail(data);
            } else {
                showError();
            }
        } catch (err) {
            console.error(err);
            showError();
        }
    }

    function renderDetail(data) {
        const poster = data.Poster !== "N/A"
            ? data.Poster
            : "https://via.placeholder.com/300x450?text=No+Image";

        document.getElementById('detail-poster').src       = poster;
        document.getElementById('detail-title').textContent   = data.Title;
        document.getElementById('detail-released').textContent = data.Released;
        document.getElementById('detail-runtime').textContent  = data.Runtime;
        document.getElementById('detail-director').textContent = data.Director;
        document.getElementById('detail-country').textContent  = data.Country;
        document.getElementById('detail-plot').textContent     = data.Plot;
        document.getElementById('detail-actors').textContent   = data.Actors;
        document.getElementById('detail-writer').textContent   = data.Writer;

        document.title = data.Title + " - LaravelStream";

        const rating = parseFloat(data.imdbRating) || 0;
        document.getElementById('detail-rating').textContent = "⭐ " + data.imdbRating + " / 10";

        setTimeout(() => {
            document.getElementById('detail-rating-bar').style.width = (rating * 10) + "%";
        }, 300);

        const genreContainer = document.getElementById('detail-genres');
        genreContainer.innerHTML = "";
        if (data.Genre && data.Genre !== "N/A") {
            data.Genre.split(", ").forEach(genre => {
                const badge = document.createElement('span');
                badge.className = "genre-badge";
                badge.textContent = genre;
                genreContainer.appendChild(badge);
            });
        }

        const ratingsContainer = document.getElementById('detail-all-ratings');
        ratingsContainer.innerHTML = "";
        if (data.Ratings && data.Ratings.length > 0) {
            data.Ratings.forEach(r => {
                const div = document.createElement('div');
                div.className = "bg-gray-700 bg-opacity-40 rounded-xl p-4 text-center";
                div.innerHTML = `
                    <p class="text-gray-400 text-xs uppercase tracking-wider mb-2">${r.Source}</p>
                    <p class="text-white font-bold text-xl">${r.Value}</p>
                `;
                ratingsContainer.appendChild(div);
            });
        } else {
            ratingsContainer.innerHTML = `<p class="text-gray-500 col-span-3">No ratings available</p>`;
        }

        document.getElementById('btn-favorite').onclick = () => {
            addToFavorite(data.imdbID, data.Title, poster);
        };

        document.getElementById('loading-state').classList.add('hidden');
        document.getElementById('detail-content').classList.remove('hidden');
    }

    function showError() {
        document.getElementById('loading-state').classList.add('hidden');
        document.getElementById('error-state').classList.remove('hidden');
    }

    async function addToFavorite(imdbID, title, poster) {
        try {
            const res = await fetch('/favorite', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ imdb_id: imdbID, title, poster })
            });
            const data = await res.json();
            alert(data.message);
        } catch (err) {
            alert('{{ __('app.failed_favorite') }}');
        }
    }
</script>

</body>
</html>