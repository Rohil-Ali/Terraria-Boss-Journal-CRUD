<x-layout title="Sign In">
  <h1>Sign In</h1>
  @error('login')
    <p class="error-messages">{{ $message }}</p>
  @enderror
  <form method="POST" action="/login">
    @csrf

    <div>
      <label for="email">Email:</label>
      <input type="text" id="email" name="email" value="{{ old('email') }}">

      @error('email')
        <p class='error-messages'>{{ $message }}</p>
      @enderror
    </div>

    <div>
      <label for="password">Password:</label>
      <input type="password" id="password" name="password" />
      @error('password')
        <p class='error-messages'>{{ $message }}</p>
      @enderror
    </div>

    <div>
      <button type="submit">Sign in</button>
    </div>

  </form>

  <form method="GET" action="/register">
    <div>
      <button type="submit">Register</button>
    </div>

</x-layout>