<x-layout title="Register">
    <h1>Register</h1>

    <form method="POST" action="/register">
        @csrf

        <div>
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}">
        @error('name')
        <p class='error-messages'>{{ $message }}</p>
        @enderror
        </div>

        <div>
            <label for="email">Email:</label>
            <input type="text" id="email" name="email" value="{{ old('email') }}">
        @error('email')
        <p class='error-messages'>{{ $message }}</p>
        @enderror
        </div>

        <div>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password">
        @error('password')
        <p class='error-messages'>{{ $message }}</p>
        @enderror
        </div>

        <div>
            <label for="password_confirmation">Confirm Password:</label>
            <input type="password" id="password_confirmation" name="password_confirmation">
        @error('password_confirmation')
        <p class='error-messages'>{{ $message }}</p>
        @enderror
        </div>

        <div>
            <button type="submit">Create Account</button>
        </div>
    </form>

    <form method="GET" action="/login">
        <div>
            <button type="submit">Already have an account? Sign in</button>
        </div>
    </form>
</x-layout>
