<!-- Component for the Boss Form - Used in create and edit views -->
@props([
    'action',
    'method' => 'POST',
    'boss' => null,
    'weaknesses' => collect(),
    'buttonText' => 'Add Boss To Journal',
    'cancelUrl' => '/bosses',
])

@auth
<h2>General Info</h2>

<form method="POST" action="{{ $action }}" class="boss-form">
  @csrf
  @if ($method !== 'POST')
    @method($method)
  @endif

  <!-- for edit page, check if there is a boss providedd -->
  @if ($boss)
    <input type="hidden" name="id" value="{{ $boss->id }}">
  @endif

  <!-- Boss Name -->
  <div class="form-group">
    <label for="boss_name">Boss Name:</label>
    <input
      type="text"
      id="boss_name"
      name="boss_name"
      placeholder="Enter the boss name - Letters and periods only"
      value="{{ old('boss_name', $boss->boss_name ?? '') }}"
    />

    @error('boss_name')
      <p class='error-messages'>{{ $message }}</p>
    @enderror
  </div>

  <!-- Biome -->
  <div class="form-group">
    <label for="biome">Biome:</label>
    <select id="biome" name="biome">
      <option value="">Select a Biome</option>

      <!-- Surface Biomes -->
      <optgroup label="Surface Biomes">
        @foreach (['forest'=>'Forest','desert'=>'Desert','snow'=>'Snow','jungle'=>'Jungle','corruption'=>'Corruption','crimson'=>'Crimson','hallow'=>'Hallow','ocean'=>'Ocean'] as $value => $label)
          <option value="{{ $value }}" {{ old('biome', $boss->biome ?? '') == $value ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
      </optgroup>

      <!-- Underground Biomes -->
      <optgroup label="Underground Biomes">
        @foreach (['underground'=>'Underground','cavern'=>'Cavern','mushroom'=>'Glowing Mushroom','underground-desert'=>'Underground Desert','underworld'=>'Underworld (Hell)'] as $value => $label)
          <option value="{{ $value }}" {{ ($boss && $boss->biome == $value) ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
      </optgroup>

      <!-- Special / Events -->
      <optgroup label="Special / Events">
        @foreach (['dungeon'=>'Dungeon','temple'=>'Jungle Temple','meteor'=>'Meteorite','sky'=>'Sky Islands','event-bloodmoon'=>'Blood Moon','event-solar-eclipse'=>'Solar Eclipse','event-pumpkin-moon'=>'Pumpkin Moon','event-frost-moon'=>'Frost Moon','event-martian-madness'=>'Martian Madness'] as $value => $label)
          <option value="{{ $value }}" {{ ($boss && $boss->biome == $value) ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
      </optgroup>
    </select>

    @error('biome')
      <p class='error-messages'>{{ $message }}</p>
    @enderror
  </div>

  <!-- Boss Health -->
  <div class="form-group">
    <label for="boss_health">Boss Health (HP):</label>
    <input
      type="text"
      id="boss_health"
      name="boss_health"
      min="1"
      placeholder="Enter the boss's health - Range: 1 - 1,000,000"
      value="{{ old('boss_health', $boss->boss_health ?? '') }}"
    />

    @error('boss_health')
      <p class='error-messages'>{{ $message }}</p>
    @enderror
  </div>  

  <!-- Weakness -->
  <div class="form-group">
    <label for="weakness_id">Weakness:</label>
    <select id="weakness_id" name="weakness_id">
      <option value="">No specific weakness</option>

      @foreach ($weaknesses as $weakness)
        <option
          value="{{ $weakness->id }}"
          {{ old('weakness_id', $boss->weakness_id ?? '') == $weakness->id ? 'selected' : '' }}>{{ $weakness->name }}
        </option>
      @endforeach
    </select>

    @error('weakness_id')
      <p class="error-messages">{{ $message }}</p>
    @enderror
  </div>

  <!-- Notes -->
  <div class="form-group">
    <label for="notes">Notes:</label>
    <textarea id="notes" name="notes" rows="4" placeholder="Write any notes. (Optional)">{{ old('notes', $boss->notes ?? '') }}</textarea>
  
    @error('notes')
      <p class='error-messages'>{{ $message }}</p>
    @enderror
  </div>

  <!-- Difficulty Rating -->
<div class="form-group">
    <label for="difficulty_rating">Difficulty:</label>

    <select id="difficulty_rating" name="difficulty_rating">
        <option value="">-- Select difficulty --</option>

        <option value="easy"
            {{ old('difficulty_rating', $boss->difficulty_rating ?? '') === 'easy' ? 'selected' : '' }}>
            Easy
        </option>

        <option value="medium"
            {{ old('difficulty_rating', $boss->difficulty_rating ?? '') === 'medium' ? 'selected' : '' }}>
            Medium
        </option>

        <option value="hard"
            {{ old('difficulty_rating', $boss->difficulty_rating ?? '') === 'hard' ? 'selected' : '' }}>
            Hard
        </option>
    </select>

    @error('difficulty_rating')
        <p class="error-messages">{{ $message }}</p>
    @enderror
</div>


  <!-- Defeated -->
  <div class="checkbox-group"> 
    <label> <input type="checkbox" name="defeated" value="1" {{ old('defeated', $boss->defeated ?? false) ? 'checked' : '' }} /> Defeated </label> 
    <label> <input type="checkbox" name="favorite" value="1" {{ old('favorite', $boss->favorite ?? false) ? 'checked' : '' }} /> Favorite </label> 
  </div>

  <!-- Buttons -->
  <div class="form-actions">
    <button type="submit">{{ $buttonText }}</button>
    <a href="{{ $cancelUrl }}">
        <button type="button">Go Back</button>
    </a>
  </div>
</form>
@endauth
@guest
<p>Please <a href="/login">log in</a> to manage your boss journal.</p>
@endguest
<div id='footer-style'></div>
