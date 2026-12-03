<x-layouts.app title="Login">
    <div style="max-width: 420px; margin: 40px auto;">
        <h1>Login</h1>

        @if (session('status'))
            <div class="alert alert-success" style="margin-bottom: 16px;">{{ session('status') }}</div>
        @endif

        <form method="POST" action="/login">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <span class="error-text" style="color: red;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
                @error('password')
                    <span class="error-text" style="color: red;">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 12px;">Login</button>
        </form>

        <p style="text-align: center; margin-top: 14px;">
            No account? <a href="/register">Register</a>
        </p>
    </div>
</x-layouts.app>