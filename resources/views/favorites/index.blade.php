@include('partials.header')

    <main class="p-6 max-w-6xl mx-auto">

        <h2 class="text-3xl font-bold text-white mb-6">{{ __('app.my_favorites') }}</h2>

        <div id="favorites-container" class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

        </div>

        <div id="empty-state" class="hidden text-center text-gray-400 mt-24 text-lg">
            <p>{{ __('app.empty') }}</p>
            <a href="{{ route('welcome') }}" class="text-purple-400 hover:text-purple-300 transition">
                ← {{ __('app.back') }}
            </a>
        </div>

    </main>

<script>
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    async function fetchFavorites() {
        try {
            const res  = await fetch('/favorite');
            const data = await res.json();

            const container = document.getElementById('favorites-container');
            const emptyState = document.getElementById('empty-state');
            container.innerHTML = '';

            if (!data.length) {
                emptyState.classList.remove('hidden');
                return;
            }

            emptyState.classList.add('hidden');
            data.forEach(movie => container.appendChild(createCard(movie)));

        } catch (err) {
            console.error('Failed to fetch favorites:', err);
        }
    }

    function createCard(movie) {
        const poster = (movie.poster && movie.poster !== 'N/A')
            ? movie.poster
            : 'https://via.placeholder.com/300x450?text=No+Image';

        const card = document.createElement('div');
        card.className = 'movie-card fade-in';
        card.innerHTML = `
            <div onclick="goToDetail('${movie.imdb_id}')">
                <img data-src="${poster}"
                    alt="${movie.title}"
                    class="w-full h-64 object-cover lazyload"
                    onerror="this.src='https://via.placeholder.com/300x450?text=No+Image'">
                <div class="p-4">
                    <h3 class="text-white font-bold text-lg mb-2 line-clamp-2">${movie.title}</h3>
                </div>
            </div>
            <div class="px-4 pb-4">
                <button class="delete-btn w-full cursor-pointer"
                        onclick="event.stopPropagation(); removeFavorite('${movie.imdb_id}', this)">
                    🗑️ {{ __('app.remove') }}
                </button>
            </div>`;

        // IntersectionObserver untuk lazy load
        const img = card.querySelector('img');
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    img.src = img.dataset.src;
                    observer.unobserve(img);
                }
            });
        });
        observer.observe(img);

        return card;
    }


    function goToDetail(imdbID) {
        window.location.href = `/movie/${imdbID}`;
    }

    async function removeFavorite(imdbID, btn) {
        if (!confirm('{{ __('app.confirm_delete') }}')) return;

        try {
            await fetch(`/favorite/${imdbID}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                },
            });

            const card = btn.closest('.movie-card');
            card.style.opacity   = '0';
            card.style.transform = 'scale(0.8)';

            setTimeout(() => {
                card.remove();
                const container = document.getElementById('favorites-container');
                if (!container.children.length) {
                    document.getElementById('empty-state').classList.remove('hidden');
                }
            }, 300);

        } catch (err) {
            alert('❌ Failed to remove from favorites');
            console.error(err);
        }
    }

    window.addEventListener('load', fetchFavorites);
</script>

</body>
</html>