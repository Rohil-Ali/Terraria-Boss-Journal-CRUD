<x-layout title="Sign In" css="auth.css">
  <main class="auth-container">
    
  <!-- login form -->
  <div class="login-container">
    <h1>Adventurer Login</h1>

    <!-- login form -->
    <form method="POST" action="/login" class="login-form">
      @csrf

      
      @error('login')
        <p class="messages error-messages">{{ $message }}</p>
      @enderror

      <div class="form-group">
        <label for="email" class="sr-only">Email:</label>
        <input type="text" id="email" name="email" placeholder="Email" value="{{ old('email') }}" class="form-input">
        @error('email')
          <p class='messages auth-error-messages'>{{ $message }}</p>
        @enderror
      </div>

      <div class="form-group">
        <label for="password" class="sr-only">Password:</label>
        <input type="password" id="password" name="password" placeholder="Password" class="form-input" />
        @error('password')
          <p class='messages auth-error-messages'>{{ $message }}</p>
        @enderror
      </div>
      
      <div class="form-actions">
        <button type="submit" class="btn btn-sign-in">Sign in</button>
      </div>

    </form>
  </div>

  <!-- register form -->
  <div class="register-container">
    <h1>Register New Journal</h1>
    <form method="POST" action="/register" class="register-form">
        @csrf

        <div class="form-group">
            <label for="name" class="sr-only">Name:</label>
            <input type="text" id="name" name="name" placeholder="Name" value="{{ old('name') }}" class="form-input">
        @error('name')
        <p class='messages auth-error-messages'>{{ $message }}</p>
        @enderror
        </div>

        <div class="form-group">
            <label for="email" class="sr-only">Email:</label>
            <input type="text" id="email" name="email" placeholder="Email" value="{{ old('email') }}" class="form-input">
        @error('email')
        <p class='messages auth-error-messages'>{{ $message }}</p>
        @enderror
        </div>

        <div class="form-group">
            <label for="password" class="sr-only">Password:</label>
            <input type="password" id="password" name="password" placeholder="Password" class="form-input">
        @error('password')
        <p class='messages auth-error-messages'>{{ $message }}</p>
        @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation" class="sr-only">Confirm Password:</label>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm Password" class="form-input">
        @error('password_confirmation')
        <p class='messages auth-error-messages'>{{ $message }}</p>
        @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-register">Create Account</button>
        </div>
    </form>
  </div>
  </main>
</x-layout>