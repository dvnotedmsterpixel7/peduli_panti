<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PeduliPanti</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            background: linear-gradient(135deg, #f8fbff, #e9f2ff);
        }

        .container {
            background: white;
            width: 100%;
            max-width: 650px;
            padding: 45px;
            border-radius: 22px;
            box-shadow: 0 10px 35px rgba(40,90,160,.12);
        }

        .header {
            text-align: center;
            margin-bottom: 35px;
        }

        .logo {
            font-family: Georgia, serif;
            font-size: 48px;
            font-weight: bold;
            color: #102b5c;
        }

        .logo span {
            color: #1474e8;
        }

        h2 {
            color: #102b5c;
            margin: 20px 0 10px;
            font-size: 34px;
        }

        p {
            color: #64748b;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 10px;
            color: #102044;
        }

        input {
            width: 100%;
            padding: 16px;
            border: 1px solid #b9c9e3;
            border-radius: 10px;
            font-size: 16px;
        }

        .error {
            color: red;
            font-size: 14px;
            margin-top: 7px;
        }

        .btn {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 10px;
            background: #1672d9;
            color: white;
            font-size: 20px;
            cursor: pointer;
        }

        .footer {
            text-align: center;
            margin-top: 25px;
        }

        a {
            color: #086ce0;
            text-decoration: none;
        }

        @media(max-width: 600px) {
            .container {
                padding: 30px 22px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div class="logo">
            Peduli<span>Panti</span>
        </div>

        <h2>Login Akun</h2>

        <p>Selamat datang kembali di PeduliPanti.</p>
    </div>

    @if(session('success'))
        <p style="color:green; margin-bottom:15px;">
            {{ session('success') }}
        </p>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Email</label>

            <input type="email"
                name="email"
                placeholder="Masukkan email Anda"
                value="{{ old('email') }}">

            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Password</label>

            <input type="password"
                name="password"
                placeholder="Masukkan password Anda">

            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn">
            Login
        </button>
    </form>

    <div class="footer">
        Belum punya akun?
        <a href="{{ route('register') }}">Daftar di sini</a>
    </div>

</div>

</body>
</html>
