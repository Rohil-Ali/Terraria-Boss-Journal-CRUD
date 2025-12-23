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
<div class="boss-form-container">
<form method="POST" action="{{ $action }}" class="boss-form">
  @csrf
  @if ($method !== 'POST')
    @method($method)
  @endif

  <!-- for edit page, check if there is a boss provided -->
  @if ($boss)
    <input type="hidden" name="id" value="{{ $boss->id }}">
  @endif

  <!-- Boss Name -->
  <div class="form-group boss-name">
    <label for="boss_name">Boss Name:</label>
    <input
      type="text"
      id="boss_name"
      name="boss_name"
      placeholder="Enter the boss name"
      value="{{ old('boss_name', $boss->boss_name ?? '') }}"
    />

    @error('boss_name')
      <p class='messages error-messages'>{{ $message }}</p>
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
      <p class='messages error-messages'>{{ $message }}</p>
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
      <p class="messages error-messages">{{ $message }}</p>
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
      placeholder="Boss health"
      value="{{ old('boss_health', $boss->boss_health ?? '') }}"
    />

    @error('boss_health')
      <p class='messages error-messages'>{{ $message }}</p>
    @enderror
  </div>  

  <!-- Description -->
  <div class="form-group boss-description">
    <label for="description">Description:</label>
    <textarea id="description" name="description" rows="4" placeholder="Write boss description. (Optional)">{{ old('description', $boss->description ?? '') }}</textarea>
  
    @error('description')
      <p class='messages error-messages'>{{ $message }}</p>
    @enderror
  </div>

  <!-- Buttons -->
  <div class="form-actions">
    <button type="submit" class="btn add-btn">{{ $buttonText }}</button>
    <a href="{{ $cancelUrl }}">
        <button type="button" class="btn back-btn">Go Back</button>
    </a>
  </div>
</form>
@endauth
@guest
  <p>Please <a href="/login">log in</a> as admin to manage bosses.</p>
@endguest
</div>