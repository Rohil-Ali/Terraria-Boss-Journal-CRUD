<x-layout title="Terraria Bosses" css="index.css">
    
    <h1>The Terrarian's Beastiary</h1>
    @if ($search)
        <h2>Search for "{{ $search }}"</h2>
    @endif

    <!-- alert letting user know if creating entry is successful -->
    <!-- @if (session('Success'))
        <p class="success-alert">{{ session('Success') }}</p>
    @endif -->
     
    <!-- Shows all boss entries -->
    <div class = 'boss-list'>
        @foreach ($bosses as $boss)
            <p class='boss-entry'><a href="/bosses/{{ $boss->id }}">{{$boss->boss_name}}</a></p>
        @endforeach
        <div class="pagination">
            {{ $bosses->links('pagination::default') }}
        </div>
    </div>
</x-layout>