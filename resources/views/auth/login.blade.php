<x-layout title="Sign In" css="auth.css">
  <h1>Sign In</h1>
  @error('login')
    <p class="login-error-messages">{{ $message }}</p>
  @enderror
  <!-- login form -->
  <form method="POST" action="/login" class="login-form">
    @csrf

    <div class="form-group">
      <label for="email" class="form-label">Email:</label>
      <input type="text" id="email" name="email" value="{{ old('email') }}" class="form-input">
      @error('email')
        <p class='error-messages'>{{ $message }}</p>
      @enderror
    </div>

    <div class="form-group">
      <label for="password" class="form-label">Password:</label>
      <input type="password" id="password" name="password" class="form-input" />
      @error('password')
        <p class='error-messages'>{{ $message }}</p>
      @enderror
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Sign in</button>
    </div>

  </form>

  <!-- register form-->
  <form method="GET" action="/register" class="register-form">
    <div class="form-actions">
      <button type="submit" class="btn btn-secondary">Register</button>
    </div>
  </form>

</x-layout>