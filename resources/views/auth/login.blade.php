<x-layout title="Sign In" css="auth.css">
  <main class="auth-container">
    
  <!-- login form -->
  <div class="login-container">
    <h1>Adventurer Login</h1>

    <!-- login form -->
    <form method="POST" action="/login" class="login-form">
      @csrf

      
      @if ($errors->login->has('login'))
        <p class="messages error-messages">
          {{ $errors->login->first('login') }}
        </p>
      @endif


      <div class="form-group">
        <label for="email" class="sr-only">Email:</label>
        <input type="text" id="email" name="email" placeholder="Email" value="{{ old('email') }}" class="form-input">
        @if ($errors->login->has('email'))
          <p class="messages auth-error-messages">
            {{ $errors->login->first('email') }}
          </p>
        @endif
      </div>

      <div class="form-group">
        <label for="password" class="sr-only">Password:</label>
        <input type="password" id="password" name="password" placeholder="Password" class="form-input" />
        @if ($errors->login->has('password'))
          <p class="messages auth-error-messages">
            {{ $errors->login->first('password') }}
          </p>
        @endif
      </div>
      
      <div class="form-actions">
        <button type="submit" class="btn btn-sign-in">Sign in</button>
        <p>Already have an account? Sign in!</p>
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
        @if ($errors->register->has('name'))
          <p class="messages auth-error-messages">
            {{ $errors->register->first('name') }}
          </p>
        @endif
        </div>

        <div class="form-group">
            <label for="email" class="sr-only">Email:</label>
            <input type="text" id="email" name="register-email" placeholder="Email" value="{{ old('register-email') }}" class="form-input">
        @if ($errors->register->has('register-email'))
          <p class="messages auth-error-messages">
            {{ $errors->register->first('register-email') }}
          </p>
        @endif
        </div>

        <div class="form-group">
            <label for="password" class="sr-only">Password:</label>
            <input type="password" id="password" name="password" placeholder="Password" class="form-input">
        @if ($errors->register->has('password'))
          <p class="messages auth-error-messages">
            {{ $errors->register->first('password') }}
          </p>
        @endif
        </div>

        <div class="form-group">
            <label for="password_confirmation" class="sr-only">Confirm Password:</label>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm Password" class="form-input">
        @if ($errors->register->has('password_confirmation'))
          <p class="messages auth-error-messages">
            {{ $errors->register->first('password_confirmation') }}
          </p>
        @endif
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-register">Create Account</button>
            <p>Don't have an account? Register now!</p>
        </div>
    </form>
  </div>
  </main>
</x-layout>