<x-layout title="Show the details for a boss" css="show.css">  
    <h1>{{ $boss->boss_name }}</h1>

    <!-- GENERAL INFO -->
    <h2>General Info</h2>

    <!-- alert letting user know if creating entry is successful -->
    <!-- @if (session('Success'))
        <div class="success-alert">
            {{ session('Success') }}
        </div>
    @endif -->
    
    <div class='boss-details'>
      <p><span>Biome:</span> {{ucfirst($boss->biome)}}</p>
      <p><span>Health:</span> {{number_format($boss->boss_health)}} HP</p>
      <p><span>Weakness:</span> <a href="/weaknesses/{{ $boss->weakness->id }}">{{ $boss->weakness->name }}</a></p>
      <p><span>Notes:</span> {{$boss->notes ?? 'No notes recorded.'}}</p>
      <p><span>Difficulty Rating:</span> {{ $boss->difficulty_rating }}/10</p>
      <p><span>Defeated:</span> {{ $boss->defeated ? 'Yes' : 'No' }}</p>
      <p><span>Favorite:</span> {{ $boss->favorite ? 'Yes' : 'No' }}</p>
    </div>

    <!-- ACTION BUTTONS -->
      <div class="form-actions">
        <a href="/bosses/{{ $boss->id }}/edit">
          <button class="button" type="button">Edit</button>
        </a>

        <form method="POST" action="/bosses/{{$boss->id}}">
          @csrf
          @method('DELETE')
          <button class="button delete-button" type="submit">Delete</button>
        </form>

        <a href="/bosses">
          <button class="button" type="button">Back to Journal</button>
        </a>
      </div>
      <div id='footer-style'></div>
</x-layout>