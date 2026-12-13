<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login GerbangSiswa</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #edf5f1;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .login-box {
            background: white;
            width: 100%;
            max-width: 400px;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 10px 30px #00000012;
        }

        h1 {
            color: #14532d;
            margin-bottom: 8px;
        }

        p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.5;
        }

        label {
            display: block;
            margin-top: 20px;
            font-size: 14px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 13px;
            margin-top: 8px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 24px;
            background: #166534;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #14532d;
        }

        .error {
            background: #fee2e2;
            color: #b91c1c;
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="login-box">

    <h1>GerbangSiswa</h1>

    <p>
        Sistem Absensi Siswa Berbasis QR Code
        <br>
        SMA Negeri 1 Sungai Tabuk
    </p>

    @if ($errors->any())
        <div class="error" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.process') }}"
          method="POST">

        @csrf

        <label for="username">Username atau NIS</label>

        <input
            id="username"
            type="text"
            name="username"
            placeholder="Masukkan username atau NIS"
            value="{{ old('username') }}"
            autocomplete="username"
            required
        >

        <label for="password">Kata Sandi</label>

        <input
            id="password"
            type="password"
            name="password"
            placeholder="Masukkan kata sandi"
            autocomplete="current-password"
            required
        >

        <button type="submit">
            Masuk
        </button>

    </form>

</div>

</body>
</html>