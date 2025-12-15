<x-layout title="Register" css="auth.css">
    <h1>Register</h1>

    <!-- register form -->
    <form method="POST" action="/register" class="register-form">
        @csrf

        <div class="form-group">
            <label for="name" class="form-label">Name:</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-input">
        @error('name')
        <p class='error-messages'>{{ $message }}</p>
        @enderror
        </div>

        <div class="form-group">
            <label for="email" class="form-label">Email:</label>
            <input type="text" id="email" name="email" value="{{ old('email') }}" class="form-input">
        @error('email')
        <p class='error-messages'>{{ $message }}</p>
        @enderror
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Password:</label>
            <input type="password" id="password" name="password" class="form-input">
        @error('password')
        <p class='error-messages'>{{ $message }}</p>
        @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation" class="form-label">Confirm Password:</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-input">
        @error('password_confirmation')
        <p class='error-messages'>{{ $message }}</p>
        @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Create Account</button>
        </div>
    </form>

    <!-- login form -->
    <form method="GET" action="/login" class="login-redirect-form">
        <div class="form-actions">
            <button type="submit" class="btn btn-secondary">Already have an account? Sign in</button>
        </div>
    </form>
</x-layout>
