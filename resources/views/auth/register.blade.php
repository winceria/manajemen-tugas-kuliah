<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - MyTask</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #17151d;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .register-box {
            width: 100%;
            max-width: 420px;
            background: #24212d;
            padding: 35px;
            border-radius: 12px;
            border: 1px solid #393342;
        }

        .logo {
            text-align: center;
            color: #ff4f9a;
            font-size: 30px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        h2 {
            color: white;
            text-align: center;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #aaa3b5;
            text-align: center;
            margin-bottom: 25px;
            font-size: 14px;
        }

        label {
            display: block;
            color: white;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 12px;
            background: #17151d;
            border: 1px solid #494252;
            border-radius: 7px;
            color: white;
            margin-bottom: 18px;
            outline: none;
        }

        input:focus {
            border-color: #ff4f9a;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #ff4f9a;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #e63883;
        }

        .bottom-text {
            color: #aaa3b5;
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
        }

        .bottom-text a {
            color: #ff4f9a;
            text-decoration: none;
            font-weight: bold;
        }

        .error {
            color: #ff7777;
            font-size: 13px;
            margin-top: -10px;
            margin-bottom: 12px;
        }
    </style>
</head>
<body>

<div class="register-box">

    <div class="logo">MyTask</div>

    <h2>Buat Akun</h2>
    <p class="subtitle">Daftar untuk menggunakan aplikasi</p>

    <form action="{{ route('register.process') }}" method="POST">
        @csrf

        <label>Nama Lengkap</label>
        <input type="text" name="name"
               value="{{ old('name') }}"
               placeholder="Masukkan nama lengkap" required>
        @error('name')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Email</label>
        <input type="email" name="email"
               value="{{ old('email') }}"
               placeholder="Masukkan email" required>
        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Password</label>
        <input type="password" name="password"
               placeholder="Minimal 8 karakter" required>
        @error('password')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Konfirmasi Password</label>
        <input type="password" name="password_confirmation"
               placeholder="Ulangi password" required>

        <button type="submit">Daftar</button>
    </form>

    <p class="bottom-text">
        Sudah punya akun?
        <a href="{{ route('login') }}">Login sekarang</a>
    </p>

</div>

</body>
</html>
