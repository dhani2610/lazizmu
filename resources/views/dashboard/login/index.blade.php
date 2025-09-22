<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="icon" type="image/x-icon" href="{{ url('images/LAZISMUH.png') }}">
</head>
<body>

    <div class="login-container">
        <div class="login-box">
            <img src="{{ asset('images/LAZISMUH.png') }}" width="80" alt="logo" class="logo">
            <h2>Login</h2>

            <form action="{{ route('check') }}" method="POST">
                @csrf
                <div class="input-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Enter your email" required>
                    @error('email')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="********" required>
                    @error('password')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="options">
                    <label><input type="checkbox"> Remember me</label>
                    {{-- <a href="#">Forgot password?</a> --}}
                </div>

                <button type="btn btn-warning">Masuk</button>
            </form>

            <p class="register-text">
                Belum memiliki akun? <a href="{{ url('/daftar') }}">Daftar</a>
            </p>
        </div>
    </div>

</body>
</html>
