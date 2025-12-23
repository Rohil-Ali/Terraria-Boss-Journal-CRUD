<x-layout title="Show the details for a boss" css="bossShow.css">  
  <main class="content-container">
    <h1>{{ $boss->boss_name }}</h1>

    @php
      $journal = $boss->users->first()?->pivot;
    @endphp

    <!-- Journal form -->
    <div class="journal-info-container">
      <form method="POST" action="/bosses/{{ $boss->id }}/journal" class="journal-form">
      @csrf

      <!-- Defeated -->
      <div class="form-group">
          <label>
              <input type="checkbox" name="defeated" class="journal-checkbox" {{ old('defeated', $journal?->defeated) ? 'checked' : '' }}> Defeated
          </label>
      </div>

      <!-- Favourite -->
      <div class="form-group">
          <label>
              <input type="checkbox" name="favourite" class="journal-checkbox" {{ old('favourite', $journal?->favourite) ? 'checked' : '' }}> Favourite
          </label>
      </div>

      <!-- Difficulty -->
      <div class="form-group">
          <label for="difficulty_rating">Difficulty</label>
          <select name="difficulty_rating" id="difficulty_rating" class="journal-select">
              <option value="">Select difficulty</option>
              @foreach (['Easy','Medium','Hard'] as $level)
                  <option value="{{ $level }}"
                      {{ old('difficulty_rating', $journal?->difficulty_rating ?? '') === $level ? 'selected' : '' }}>
                      {{ $level }}
                  </option>
              @endforeach
          </select>

          @error('difficulty_rating')
            <p class="messages error-messages">{{ $message }}</p>
          @enderror
      </div>

      <!-- Notes -->
      <div class="form-group">
          <label for="notes">Notes</label>
          <textarea name="notes" id="notes" rows="4" class="journal-textarea" placeholder="Write your thoughts...">{{ old('notes', $journal?->notes) }}</textarea>

          @error('notes')
            <p class='messages error-messages'>{{ $message }}</p>
          @enderror
      </div>

      <button type="submit" class="btn journal-btn">Save Journal Entry</button>
      </form>
    </div>

    <!-- boss details  -->
    <div class="boss-details-container">
      <h2>Boss Details</h2>
      
      <div class='details'>
        <p><span class='label'>Biome:</span> {{ucfirst($boss->biome)}}</p>
        <p><span class='label'>Health:</span> {{number_format($boss->boss_health)}} HP</p>
        <p><span class='label'>Weakness:</span> <a href="/weaknesses/{{ $boss->weakness->id }}">{{ $boss->weakness->name }}</a></p>
        <p><span class='label'>Description:</span> {{$boss->description ?? 'No description recorded.'}}</p>
      </div>

      <div class="actions">
        @can('admin-only')
        <a href="/bosses/{{ $boss->id }}/edit">
          <button class="btn form-btn" type="button">Edit</button>
        </a>

        <form method="POST" action="/bosses/{{$boss->id}}">
          @csrf
          @method('DELETE')
          <button class="btn delete-btn" type="submit">Delete</button>
        </form>
        @endcan

        <a href="{{ url('/bosses') . '?' . http_build_query(request()->query()) }}">
          <button class="btn form-btn" type="button">Back to Journal</button>
        </a>
      </div>
    </div>
  </main>
</x-layout>