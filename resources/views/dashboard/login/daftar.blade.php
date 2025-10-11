<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link rel="icon" type="image/x-icon" href="{{ url('images/LAZISMUH.png') }}">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <img src="{{ asset('images/LAZISMUH.png') }}" width="80" alt="logo" class="logo">
            <h2>Daftar Akun Lazismu</h2>
            <p>Silakan daftar untuk melanjutkan</p>
            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div class="input-group">
                    <label for="name">Sebagai</label>
                    <select name="role" id="" class="form-control">
                        <option value="donatur">Donatur</option>
                        <option value="masyarakat">Masyarakat</option>
                        <option value="operator ambulance">Operator Ambulance</option>
                    </select>
                    @error('role')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>
                <div class="input-group">
                    <label for="name">Nama</label>
                    <input name="name" type="text" placeholder="Your Name" value="{{ old('name') }}">
                    @error('name')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>
                <div class="input-group">
                    <label for="email">Email</label>
                    <input name="email" type="email" placeholder="email@example.com" value="{{ old('email') }}">
                    @error('email')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>
                <div class="input-group">
                    <label for="phone">Nomor Telepon</label>
                    <input name="phone" type="number" placeholder="Contoh : 0811222333" value="{{ old('phone') }}">
                    @error('phone')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>
                <div class="input-group">
                    <label for="password">Password</label>
                    <input name="password" type="password" placeholder="**********">
                    @error('password')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>
                <div class="input-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input name="password_confirmation" type="password" placeholder="**********">
                </div>
                <button type="submit">Daftar</button>
            </form>
        </div>
    </div>
</body>
</html>
