<x-layout title="Edit Boss" css="boss-form.css">
  <main class="content-container">
    <h1>Edit the details for {{ $boss->boss_name }}</h1>
    <x-boss-form :boss="$boss" :weaknesses="$weaknesses" action="/bosses/{{ $boss->id }}" method="PATCH" buttonText="Save Changes" :cancelUrl="'/bosses/' . $boss->id" />
  </main>
</x-layout>
