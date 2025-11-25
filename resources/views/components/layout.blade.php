@props([
  'title',
  'css' => null,
  ])

<!DOCTYPE html>
<html>
  <head>
    <title>{{$title}}</title>
    <meta http-equiv="content-type" content="text/html;charset=utf-8" />
    <!-- main css file for the page -->
    <link href="{{asset('css/style.css')}}" type="text/css" rel="stylesheet" />
    <!-- optional specific css files -->
    @if ($css)
      <link href="{{asset('css/' . $css)}}" rel="stylesheet" />
    @endif
  </head>
  <body>
    <nav id='main-nav'>
      <!-- navigation links -->
      <ul>
        <li><a href="/bosses">Home</a></li>
        <li><a href="/bosses/create">Add New Boss</a></li>
        <li><a href="/bosses/about">About</a></li>
      </ul>
      <!-- search bar -->
      <form method="GET" action="/bosses">
        <input type="text" name="search" id="search" placeholder="Search bosses">
        <button id="search-button" type="submit">Search</button>
      </form>
      @error('search')
        <p class='search-error-messages'>{{ $message }}</p>
      @enderror
    </nav>
    {{$slot}}
  </body>
</html>