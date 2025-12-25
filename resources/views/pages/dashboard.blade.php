<x-layout title="Dashboard" css="dashboard.css">
    <main class="content-container">
        <div id="dashboard-root"
             class='tw'
             data-stats='@json($stats)'
             data-favourites='@json($favourites)'>
        </div>
    </main>

    @vite(['resources/js/dashboard.jsx'])
</x-layout>
