<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f4f4f4;
        }

        /* Tambahan untuk warna teks */
        .text-success {
            color: green;
            font-weight: bold;
        }

        .text-danger {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <h2 style="text-align: center;">Laporan Transaksi</h2>
    <p><strong>Total Pemasukan:</strong> Rp{{ number_format($totalPemasukan, 2) }}</p>
    <p><strong>Total Pengeluaran:</strong> Rp{{ number_format($totalPengeluaran, 2) }}</p>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Akun</th>
                <th>Jumlah</th>
                <th>Jenis</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $tx)
            <tr>
                <td>{{ \Carbon\Carbon::parse($tx->date)->format('d M Y') }}</td>
                <td>{{ $tx->category->name }}</td>
                <td>{{ $tx->account->name }}</td>
                <td>Rp{{ number_format($tx->amount, 2) }}</td>
                <td class="{{ $tx->type == 'income' ? 'text-success' : 'text-danger' }}">
                    {{ $tx->type == 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                </td>

                <td>{{ $tx->description ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>