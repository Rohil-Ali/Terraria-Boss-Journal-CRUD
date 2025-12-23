<x-layout title="Add new Boss" css="boss-form.css">
  <main class="content-container">
    <h1>Add a new Boss</h1>
    <x-boss-form :weaknesses="$weaknesses" action="/bosses" method="POST" buttonText="Add Boss To Journal" cancelUrl="/bosses" />
  </main>
</x-layout>
