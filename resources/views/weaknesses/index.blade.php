<x-layout title="Weaknesses" css="weaknessIndex.css">
    <main class='content-container'>
        <h1>Weaknesses</h1>
        
        <div class="weakness-grid">
            @foreach ($weaknesses as $weakness)
            <div class="weakness-entry">
                <a href="/weaknesses/{{ $weakness->id }}">
                    <p class="weakness-name">{{$weakness->name}}</p>
                    <p class="weakness-description">{{ Str::limit($weakness->description, 100) }}</p>
                </a>
            </div>
            @endforeach
        </div>
    </main>
</x-layout>