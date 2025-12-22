<x-layout title="Terraria Bosses" css="bossIndex.css">
    <main class='content-container'>
        <h1>The Terrarian's Beastiary</h1>

        @if (!empty($filters['search']))
            <h2 class="search-results">Search results for "{{ $filters['search'] }}"</h2>
        @endif

        <!-- filters form -->
        <div class="filters-container">
            <form method="GET" action="/bosses" class="filter-form">

                <!-- Status -->
                <div class="filter-group">
                    <label for="status" class="filter-label">Filter By Status:</label>
                    <select name="status" class="filter-select">
                        <option value="all">Easy/Medium/Hard</option>
                        <option value="defeated" {{ ($filters['status'] ?? '') === 'defeated' ? 'selected' : '' }}>Defeated</option>
                        <option value="undefeated" {{ ($filters['status'] ?? '') === 'undefeated' ? 'selected' : '' }}>Not Defeated</option>
                    </select>
                </div>

                <!-- Difficulty -->
                <div class="filter-group">
                    <label for="difficulty" class="filter-label">Filter By Difficulty:</label>
                    <select name="difficulty" class="filter-select">
                        <option value="">Defeated/Not Defeated</option>
                        <option value="easy" {{ ($filters['difficulty'] ?? '') === 'easy' ? 'selected' : '' }}>Easy</option>
                        <option value="medium" {{ ($filters['difficulty'] ?? '') === 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="hard" {{ ($filters['difficulty'] ?? '') === 'hard' ? 'selected' : '' }}>Hard</option>
                    </select>
                </div>
                <!-- Favourite -->
                <div class="filter-group">
                    <label> 
                        <input type="checkbox" class="filter-checkbox" name="favourite" value="1" {{ ($filters['favourite'] ?? false) ? 'checked' : '' }} /> <span class="filter-label">Favourites Only</span> 
                    </label> 
                </div>

                <div class="filter-group">
                    <button type="submit" class="btn filter-btn">Apply filters</button>
                    <a href="/bosses" class="btn filter-btn reset-filter-btn">Reset filters</a>
                </div>
            </form>
        </div>
        
        <!-- Shows all boss entries -->
        <div class="boss-grid">
            @foreach ($bosses as $boss)
            @php
                $journal = $boss->users->first()?->pivot;
            @endphp

            <a href="{{ url('/bosses/' . $boss->id) . '?' . http_build_query(request()->query()) }}" class="boss-card">

                <div class="boss-card-header">
                    <img src="{{ asset('images/bosses/' . $boss->image_filename) }}" alt="{{ $boss->boss_name }}">

                    <div class="boss-card-section-1">
                        <h3>{{ $boss->boss_name }}</h3>
                        <span class="tag {{ strtolower($journal?->difficulty_rating ?? '') }}">
                          Difficulty: {{ $journal?->difficulty_rating ?? '—' }}
                        </span>
                    </div>
                </div>
                
                <div class="boss-card-section-2">
                    <!-- make this a button later -->

                    @if ($journal?->defeated)
                        <span class="status defeated">Defeated</span>
                    @else
                        <span class="status not-defeated">Not Defeated</span>
                    @endif

                     @if ($journal?->favourite)
                        <span class="star">⭐</span>
                    @else
                        <span class="star empty">☆</span>
                    @endif
                </div>

            </a>
            @endforeach
        </div>

        <div class="pagination-container">
            {{ $bosses->links('pagination::default') }}
        </div>
    </main>
</x-layout>