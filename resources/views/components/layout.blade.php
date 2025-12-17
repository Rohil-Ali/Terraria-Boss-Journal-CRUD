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

      @auth
      <div class="user-info">
          <span class="user-name">
              Logged in as {{ Auth::user()->name }}
          </span>

          <form method="POST" action="/logout">
              @csrf
              <button type="submit" class="logout-btn">Logout</button>
          </form>
      </div>
      @endauth

      <ul>
        @guest
          <li><a href="/login">Sign in</a></li>
        @endguest

        <li><a href="/dashboard">Home</a></li>
        @auth
        <li><a href="/bosses">Bosses</a></li>
        @can('admin-only')
        <li><a href="/bosses/create">Add New Boss</a></li>
        @endcan
        @endauth
        <li><a href="/weaknesses">Weaknesses</a></li>
        <li><a href="/about">About</a></li>
      </ul>
      @auth
      <!-- search bar -->
      <form method="GET" action="/bosses">
        <input type="text" name="search" id="search" placeholder="Search bosses">
        <button id="search-button" type="submit">Search</button>
      </form>
    @endauth
    </nav>

    <!-- display search error messages -->
    @auth
    @error('search')
      <p class='search-error-messages'>{{ $message }}</p>
    @enderror
    @endauth


    @if (session('error'))
      <div class="error-messages">
          {{ session('error') }}
      </div>
    @endif


    @if (session('Success'))
        <div class="success-alert">
            {{ session('Success') }}
        </div>
    @endif
    
    {{$slot}}
  </body>
</html>