<x-layout title="Terraria Bosses" css="index.css">
    
    <h1>The Terrarian's Beastiary</h1>

    @if (!empty($filters['search']))
        <h2>Search for "{{ $filters['search'] }}"</h2>
    @endif

    <!-- filters -->
    <form method="GET" action="/bosses" class="filters">

    <!-- Status -->
    <select name="status">
        <option value="all">All</option>
        <option value="defeated" {{ ($filters['status'] ?? '') === 'defeated' ? 'selected' : '' }}>Defeated</option>
        <option value="undefeated" {{ ($filters['status'] ?? '') === 'undefeated' ? 'selected' : '' }}>Not Defeated</option>
    </select>

    <!-- Difficulty -->
    <select name="difficulty">
        <option value="">All difficulties</option>
        <option value="easy" {{ ($filters['difficulty'] ?? '') === 'easy' ? 'selected' : '' }}>Easy</option>
        <option value="medium" {{ ($filters['difficulty'] ?? '') === 'medium' ? 'selected' : '' }}>Medium</option>
        <option value="hard" {{ ($filters['difficulty'] ?? '') === 'hard' ? 'selected' : '' }}>Hard</option>
    </select>

    <!-- Favourite -->
    <label> <input type="checkbox" name="favourite" value="1" {{ ($filters['favourite'] ?? false) ? 'checked' : '' }} /> Favourite </label> 

    <button type="submit">Apply filters</button>
    <a href="/bosses" class="reset-filters">Reset filters</a>
</form>

    <!-- alert letting user know if creating entry is successful -->
    <!-- @if (session('Success'))
        <p class="success-alert">{{ session('Success') }}</p>
    @endif -->
     
    <!-- Shows all boss entries -->
    <div class = 'list'>
        @foreach ($bosses as $boss)
            <p class='entry'><a href="{{ url('/bosses/' . $boss->id) . '?' . http_build_query(request()->query()) }}">{{ $boss->boss_name }}</a></p>
        @endforeach
        <div class="pagination">
            {{ $bosses->links('pagination::default') }}
        </div>
    </div>
</x-layout>