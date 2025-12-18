<x-layout title="Terraria Bosses" css="bossIndex.css">
    <main class='content-container'>
        <h1>The Terrarian's Beastiary</h1>

        @if (!empty($filters['search']))
            <h2 class="search-results">Search results for "{{ $filters['search'] }}"</h2>
        @endif

        <!-- filters form -->
        <form method="GET" action="/bosses" class="filter-form">

            <!-- Status -->
            <select name="status" class="filter-select">
                <option value="all">All</option>
                <option value="defeated" {{ ($filters['status'] ?? '') === 'defeated' ? 'selected' : '' }}>Defeated</option>
                <option value="undefeated" {{ ($filters['status'] ?? '') === 'undefeated' ? 'selected' : '' }}>Not Defeated</option>
            </select>

            <!-- Difficulty -->
            <select name="difficulty" class="filter-select">
                <option value="">All difficulties</option>
                <option value="easy" {{ ($filters['difficulty'] ?? '') === 'easy' ? 'selected' : '' }}>Easy</option>
                <option value="medium" {{ ($filters['difficulty'] ?? '') === 'medium' ? 'selected' : '' }}>Medium</option>
                <option value="hard" {{ ($filters['difficulty'] ?? '') === 'hard' ? 'selected' : '' }}>Hard</option>
            </select>

            <!-- Favourite -->
            <label> <input type="checkbox" class="filter-checkbox" name="favourite" value="1" {{ ($filters['favourite'] ?? false) ? 'checked' : '' }} /> Favourite </label> 

            <button type="submit" class="btn">Apply filters</button>
            <a href="/bosses" class="btn reset-filters">Reset filters</a>
        </form>
        
        <!-- Shows all boss entries -->
        <div class="boss-grid">
            @foreach ($bosses as $boss)
            @php
                $journal = $boss->users->first()?->pivot;
            @endphp

            <a href="{{ url('/bosses/' . $boss->id) . '?' . http_build_query(request()->query()) }}" class="boss-card">
                <div class="boss-card-header">
                    <h3>{{ $boss->boss_name }}</h3>

                    <!-- make this a button later -->
                    @if ($journal?->favourite)
                        <span class="star">⭐</span>
                    @else
                        <span class="star empty">☆</span>
                    @endif
                </div>

                <div class="boss-tags">
                    <span class="tag {{ strtolower($journal?->difficulty_rating ?? '') }}">
                        {{ $journal?->difficulty_rating ?? '—' }}
                    </span>
                </div>

                <div class="boss-status">
                    @if ($journal?->defeated)
                        <span class="status defeated">Defeated</span>
                    @else
                        <span class="status not-defeated">Not Defeated</span>
                    @endif
                </div>
            </a>
            @endforeach
        </div>

        <div class="pagination">
            {{ $bosses->links('pagination::default') }}
        </div>
    </main>
</x-layout>