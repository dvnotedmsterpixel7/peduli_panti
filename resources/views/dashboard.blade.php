
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - PeduliPanti</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f6ff;
            padding: 30px;
        }

        .container {
            max-width: 700px;
            margin: 80px auto;
            padding: 40px;
            background: white;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 20px #d6e2f5;
        }

        h1 {
            color: #102b5c;
        }

        button {
            padding: 12px 30px;
            background: #1672d9;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Selamat Datang di PeduliPanti</h1>

    <p>
        Halo, {{ Auth::user()->name }}!
    </p>

    <p>
        Anda berhasil masuk ke akun PeduliPanti.
    </p>

    <br>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>

</div>

</body>
</html>
