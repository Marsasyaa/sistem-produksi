<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Admin Barang Produksi</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #1e293b;
            color: white;
            position: fixed;
            padding: 25px 20px;
        }

        .sidebar h2 {
            margin-bottom: 30px;
            font-size: 20px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 14px;
            margin-bottom: 8px;
            border-radius: 8px;
        }

        .sidebar a:hover {
            background: #334155;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            color: #1e293b;
            margin-bottom: 8px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .card h3 {
            color: #64748b;
            margin-bottom: 15px;
        }

        .card p {
            font-size: 28px;
            font-weight: bold;
            color: #1e293b;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>Admin Produksi</h2>

        <a href="/">Dashboard</a>
        <a href="#">Data Bahan Baku</a>
        <a href="#">Data Produk</a>
        <a href="#">Bill of Materials</a>
        <a href="#">Work Order</a>
        <a href="#">Hasil Produksi</a>
        <a href="#">Persediaan</a>
        <a href="#">Laporan</a>
        <a href="#">Manajemen User</a>
    </div>

    <div class="main">
        <div class="header">
            <h1>Dashboard</h1>
            <p>Selamat datang di Sistem Admin Barang Produksi.</p>
        </div>

        <div class="cards">
            <div class="card">
                <h3>Data Bahan Baku</h3>
                <p>0</p>
            </div>

            <div class="card">
                <h3>Data Produk</h3>
                <p>0</p>
            </div>

            <div class="card">
                <h3>Work Order</h3>
                <p>0</p>
            </div>
        </div>
    </div>

</body>
</html>