<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Dashboard GerbangSiswa</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #edf5f1;
            padding: 30px;
        }

        .container {
            max-width: 800px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
        }

        h1 {
            color: #166534;
        }

        button {
            background: #dc2626;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>GerbangSiswa</h1>

    <h2>Selamat datang, {{ $user->name }}</h2>

    @if ($user->isOperator())

        <h3>Dashboard Operator</h3>

        <p>Anda masuk sebagai operator sekolah.</p>

    @elseif ($user->isSiswa())

        <h3>Dashboard Siswa</h3>

        <p>NIS : {{ $user->username }}</p>

        <p>Kelas : {{ $user->class_name }}</p>

    @endif

    <form action="{{ route('logout') }}"
          method="POST">

        @csrf

        <button type="submit">
            Keluar
        </button>

    </form>

</div>

</body>
</html>