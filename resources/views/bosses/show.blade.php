<x-layout title="Show the details for a boss" css="bossShow.css">  
    <h1>{{ $boss->boss_name }}</h1>

    @php
      $journal = $boss->users->first()?->pivot;
    @endphp

    <!-- Journal form -->
    <form method="POST" action="/bosses/{{ $boss->id }}/journal" class="journal-form">
    @csrf

    <!-- Defeated -->
    <div class="form-group">
        <label>
            <input type="checkbox" name="defeated" {{ old('defeated', $journal?->defeated) ? 'checked' : '' }}> Defeated
        </label>
    </div>

    <!-- Favourite -->
    <div class="form-group">
        <label>
            <input type="checkbox" name="favourite" {{ old('favourite', $journal?->favourite) ? 'checked' : '' }}> Favourite
        </label>
    </div>

    <!-- Difficulty -->
    <div class="form-group">
        <label for="difficulty_rating">Difficulty</label>
        <select name="difficulty_rating" id="difficulty_rating">
            <option value="">Select difficulty</option>
            @foreach (['Easy','Medium','Hard'] as $level)
                <option value="{{ $level }}"
                    {{ old('difficulty_rating', $journal?->difficulty_rating ?? '') === $level ? 'selected' : '' }}>
                    {{ $level }}
                </option>
            @endforeach
        </select>

        @error('difficulty_rating')
          <p class="error-messages">{{ $message }}</p>
        @enderror
    </div>

    <!-- Notes -->
    <div class="form-group">
        <label for="notes">Notes</label>
        <textarea name="notes" id="notes" rows="4" placeholder="Write your thoughts...">{{ old('notes', $journal?->notes) }}</textarea>

        @error('notes')
          <p class='error-messages'>{{ $message }}</p>
        @enderror
    </div>

    <button type="submit" class="button">Save Journal Entry</button>
    </form>

    <!-- GENERAL INFO -->
    <h2>General Info</h2>
    
    <div class='details'>
      <p><span class='label'>Biome:</span> {{ucfirst($boss->biome)}}</p>
      <p><span class='label'>Health:</span> {{number_format($boss->boss_health)}} HP</p>
      <p><span class='label'>Weakness:</span> <a href="/weaknesses/{{ $boss->weakness->id }}">{{ $boss->weakness->name }}</a></p>
      <p><span class='label'>Description:</span> {{$boss->description ?? 'No description recorded.'}}</p>
    </div>

    <!-- ACTION BUTTONS -->
      <div class="actions">
      @can('admin-only')
        <a href="/bosses/{{ $boss->id }}/edit">
          <button class="button" type="button">Edit</button>
        </a>

        <form method="POST" action="/bosses/{{$boss->id}}">
          @csrf
          @method('DELETE')
          <button class="button delete-button" type="submit">Delete</button>
        </form>
      @endcan

        <a href="{{ url('/bosses') . '?' . http_build_query(request()->query()) }}">
          <button class="button" type="button">Back to Journal</button>
        </a>
      </div>
      <div id='footer-style'></div>
</x-layout>