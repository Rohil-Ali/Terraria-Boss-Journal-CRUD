<x-layout title="Show the details for a weakness" css="weaknessShow.css">  
    <main class='content-container'>
        <h1>{{ $weakness->name }}</h1>

        

        <div class='details'>
            <h2><span>Description:</span></h2>
            <p>{{ $weakness->description }}</p>
            <h2><span>Best Strategy:</span></h2>
            <p>{{ $weakness->best_strategy }}</p>
        </div>

        <div class="actions">
            <a href="/weaknesses" class="btn back-btn">Back to Weaknesses</a>
        </div>
        
    </main>
</x-layout>