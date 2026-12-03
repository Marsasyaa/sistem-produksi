<!DOCTYPE html>
<html>
<head>
    <title>Laporan Produksi</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #eeeeee;
        }
    </style>
</head>
<body>

    <h2>LAPORAN HASIL PRODUKSI</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor WO</th>
                <th>Produk</th>
                <th>Target Produksi</th>
                <th>Jumlah Produksi</th>
                <th>Jumlah Reject</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($productionResults as $result)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $result->workOrder->nomor_wo }}</td>
                    <td>{{ $result->workOrder->product->nama_produk }}</td>
                    <td>{{ $result->workOrder->target_produksi }}</td>
                    <td>{{ $result->jumlah_produksi }}</td>
                    <td>{{ $result->jumlah_reject }}</td>
                    <td>{{ ucfirst($result->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
