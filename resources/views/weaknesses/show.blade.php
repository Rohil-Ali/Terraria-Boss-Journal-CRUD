<x-layout title="Show the details for a weakness" css="show.css">  
    <h1>{{ $weakness->name }}</h1>

    <!-- GENERAL INFO -->
    <h2>General Info</h2>

    <!-- alert letting user know if creating entry is successful -->
    <!-- @if (session('Success'))
        <div class="success-alert">
            {{ session('Success') }}
        </div>
    @endif -->
    
    <div class='details'>
        <p><span>Name:</span> {{ $weakness->name }}</p>
        <p><span>Description:</span> {{$weakness->description}}</p>
        <p><span>Best Strategy:</span> {{$weakness->best_strategy}}</p>
    </div>

    <div id='footer-style'></div>
</x-layout>