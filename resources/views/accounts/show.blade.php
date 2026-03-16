@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Detail Akun: {{ $account->name }}</h2>
    <p><strong>Saldo:</strong> Rp{{ number_format($account->balance, 2, ',', '.') }}</p>

    <h4>Transaksi Terkait</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Tipe</th>
                <th>Jumlah</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $transaction)
            <tr>
                <td>{{ $transaction->date }}</td>
                <td>{{ $transaction->category->name ?? '-' }}</td>
                <td>
                    {{ $transaction->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                </td>
                <td>Rp{{ number_format($transaction->amount, 2, ',', '.') }}</td>
                <td>{{ $transaction->description }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5">Tidak ada transaksi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ route('accounts.export.pdf', $account->id) }}" class="btn btn-success btn-sm" target="_blank">
        <i class="fas fa-file-pdf"></i> Export PDF
    </a>
    <a href="{{ route('accounts.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
</div>
@endsection