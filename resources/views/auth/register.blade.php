<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - PeduliPanti</title>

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
            padding: 30px 15px;
            background: linear-gradient(135deg, #f8fbff, #e9f2ff);
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: "";
            position: fixed;
            width: 550px;
            height: 300px;
            right: -150px;
            top: -130px;
            background: #d8e9ff;
            border-radius: 45%;
            transform: rotate(20deg);
            z-index: -1;
        }

        body::after {
            content: "";
            position: fixed;
            width: 650px;
            height: 200px;
            left: -150px;
            bottom: -100px;
            background: #d8e9ff;
            border-radius: 50%;
            transform: rotate(15deg);
            z-index: -1;
        }

        .container {
            width: 100%;
            max-width: 800px;
            padding: 50px;
            background: rgba(255,255,255,0.96);
            border-radius: 25px;
            box-shadow: 0 10px 35px rgba(40,90,160,0.12);
        }

        .header {
            text-align: center;
            margin-bottom: 45px;
        }

        .logo {
            font-family: Georgia, serif;
            font-size: 55px;
            font-weight: bold;
            color: #102b5c;
            margin-bottom: 20px;
        }

        .logo span {
            color: #1474e8;
        }

        h2 {
            color: #102b5c;
            font-size: 38px;
            margin-bottom: 12px;
        }

        .subtitle {
            color: #60718f;
            font-size: 20px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-size: 19px;
            font-weight: bold;
            color: #102044;
        }

        input {
            width: 100%;
            padding: 17px 22px;
            border: 1px solid #b9c9e3;
            border-radius: 12px;
            font-size: 18px;
            outline: none;
        }

        input:focus {
            border-color: #1474e8;
            box-shadow: 0 0 5px rgba(20,116,232,0.2);
        }

        .password-box {
            position: relative;
        }

        .password-box input {
            padding-right: 100px;
        }

        .toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #64748b;
            cursor: pointer;
            font-size: 13px;
        }

        .error {
            color: #dc2626;
            font-size: 14px;
            margin-top: 7px;
        }

        .success {
            padding: 12px;
            background: #dcfce7;
            color: #166534;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .btn {
            width: 100%;
            padding: 17px;
            background: linear-gradient(90deg, #1672d9, #1268c9);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 22px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 5px;
        }

        .btn:hover {
            background: #105bb2;
        }

        .footer {
            text-align: center;
            margin-top: 28px;
            color: #64748b;
            font-size: 18px;
        }

        .footer a {
            color: #086ce0;
            text-decoration: none;
            font-weight: bold;
        }

        @media(max-width: 600px) {
            .container {
                padding: 30px 22px;
            }

            .logo {
                font-size: 38px;
            }

            h2 {
                font-size: 29px;
            }

            .subtitle {
                font-size: 15px;
            }

            label {
                font-size: 16px;
            }

            input {
                font-size: 15px;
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

        <h2>Daftar Akun</h2>

        <p class="subtitle">
            Bergabunglah untuk berbagi dan peduli bersama kami.
        </p>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Nama Lengkap</label>

            <input type="text"
                name="name"
                placeholder="Masukkan nama lengkap Anda"
                value="{{ old('name') }}">

            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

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

            <div class="password-box">
                <input type="password"
                    name="password"
                    id="password"
                    placeholder="Masukkan password Anda">

                <button type="button" class="toggle"
                    onclick="togglePassword('password', this)">
                    Tampilkan
                </button>
            </div>

            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Konfirmasi Password</label>

            <div class="password-box">
                <input type="password"
                    name="password_confirmation"
                    id="password_confirmation"
                    placeholder="Ulangi password Anda">

                <button type="button" class="toggle"
                    onclick="togglePassword('password_confirmation', this)">
                    Tampilkan
                </button>
            </div>
        </div>

        <button type="submit" class="btn">
            Daftar
        </button>
    </form>

    <div class="footer">
        Sudah punya akun?
        <a href="{{ route('login') }}">Login di sini</a>
    </div>

</div>

<script>
    function togglePassword(id, button) {
        const input = document.getElementById(id);

        if (input.type === "password") {
            input.type = "text";
            button.innerText = "Sembunyikan";
        } else {
            input.type = "password";
            button.innerText = "Tampilkan";
        }
    }
</script>

</body>
</html>
