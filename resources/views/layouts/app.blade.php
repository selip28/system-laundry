<!DOCTYPE html>
<html>
<head>
    <title>Laundry System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
        }

        .sidebar {
            height: 100vh;
            background: #1e1e2d;
            color: white;
            padding: 20px;
        }

        .sidebar a {
            color: #ccc;
            display: block;
            padding: 10px;
            text-decoration: none;
            border-radius: 8px;
        }

        .sidebar a:hover {
            background: #2c2c3a;
            color: white;
        }

        .main {
            padding: 20px;
        }

        .card {
            border-radius: 12px;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar">
            <h4 class="mb-4">Laundry</h4>

            <a href="#">Dashboard</a>
            <a href="{{ route('cabang.index') }}">Cabang</a>
            <a href="#">Pelanggan</a>
            <a href="#">Transaksi</a>
            <a href="#">Laporan</a>
        </div>

        <!-- CONTENT -->
        <div class="col-md-10 main">
            @yield('content')
        </div>

    </div>
</div>

</body>
</html>