<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Pengaduan Siswa') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

    <style>
        .table-wrap {
            background:white;
            border-radius:12px;
        }

        table {
            width:100%;
            border-collapse:collapse;
        }

        th, td {
            padding:12px;
            border-bottom:1px solid #eee;
        }
    </style>
</head>

<body class="bg-gray-100 text-gray-800">

    {{-- INI PENTING BANGET --}}
    @yield('content')

</body>
</html>