@props([
  'title',
  'css' => null,
  ])

<!DOCTYPE html>
<html>
  <head>
    <title>{{$title}}</title>
    <meta http-equiv="content-type" content="text/html;charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <!-- <link rel="preload" href="/fonts/AndyBold.OTF" as="font" type="font/otf" crossorigin> -->
    <link rel="preload" as="image" href="/images/bg/background.webp"/>
    <!-- main css file for the page -->
    <link href="{{asset('css/style.css')}}" type="text/css" rel="stylesheet" />
    <!-- optional specific css files -->
    @if ($css)
      <link href="{{asset('css/' . $css)}}" rel="stylesheet" />
    @endif
    
  </head>
  <body>
    <div class="site-background"></div>
    <nav class='main-nav'>

      <!-- user information -->
      <div class="nav-left">
        <img src="{{asset('images/icons/player.webp')}}" alt="Player" class="player-icon"/>
        @auth
        <div class="user-info">
          <p class="user-label">Logged in as</p>
          <p class="user-name">{{ auth()->user()->name }}</p>
        </div>
        <form method="POST" action="/logout">
          @csrf
          <button type="submit" class="btn logout-btn">Logout</button>
        </form>
        @endauth

        @guest
        <a href="/login" class="btn login-btn">Sign in</a>
        @endguest
      </div>
      
      <!-- navigation link -->
       
      <div class="nav-center">
        <ul class='nav-links'>
          @auth
          <li class='nav-item'>
            <a href="/dashboard">
              <img src="{{asset('images/icons/home.png')}}" alt="Home" class="nav-icon"/>
              <span>Dashboard</span>
            </a>
          </li>

          
          <li class='nav-item'>
            <a href="/bosses">
              <img src="{{asset('images/icons/boss.webp')}}" alt="Bosses" class="nav-icon"/>
              <span>Bosses</span>
            </a>
          </li>
          
          @can('admin-only')
          <li class='nav-item'>
            <a href="/bosses/create">
              <img src="{{asset('images/icons/add.svg')}}" alt="Add Boss" class="nav-icon"/>
              <span>Add Boss</span>
            </a>
          </li>
          @endcan
          @endauth  

          <li class='nav-item'>
            <a href="/weaknesses">
              <img src="{{asset('images/icons/weakness.svg')}}" alt="Weaknesses" class="nav-icon"/>
              <span>Weaknesses</span>
            </a>
          </li>

          <li class='nav-item'>
            <a href="/about">
              <img src="{{asset('images/icons/about.png')}}" alt="About" class="nav-icon"/>
              <span>About</span>
            </a>
          </li>
          
        </ul>
      </div>
      
      <!-- search bar -->
      <div class="nav-right">
        @auth
        <form method="GET" action="/bosses" class="search-form">
          <input type="text" name="search" class="search-bar" placeholder="Search bosses">
          <button class="btn search-button" type="submit">Search</button>
        </form>
        @endauth
      </div>
      

    </nav>

    <!-- display error messages -->
    <div class="alerts">
      @auth
      @error('search')
        <p class='messages search-error-messages'>{{ $message }}</p>
      @enderror
      @endauth

      @if (session('error'))
        <div class="messages error-messages">{{ session('error') }}</div>
      @endif

      @if (session('Success'))
        <div class="messages success-alert">{{ session('Success') }}</div>
      @endif
    </div>
    
    {{$slot}}
  </body>
</html>