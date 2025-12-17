<x-layout title="Weaknesses" css="weaknessIndex.css">
    
    <h1>Weaknesses</h1>

    <!-- alert letting user know if creating entry is successful -->
    <!-- @if (session('Success'))
        <p class="success-alert">{{ session('Success') }}</p>
    @endif -->
     
    <!-- Shows all weaknesses entries -->
    <div class = 'list'>
        @foreach ($weaknesses as $weakness)
            <p class='entry'><a href="/weaknesses/{{ $weakness->id }}">{{$weakness->name}}</a></p>
        @endforeach
        
    </div>
</x-layout>