@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Daftar Transaksi & Grafik</h2>

    <div class="row">
        <!-- Kolom Daftar Transaksi -->
        <div class="col-md-6">
            <a href="{{ route('transactions.create') }}" class="btn btn-primary mb-3">Tambah Transaksi Baru</a>

            <!-- Wrapper scrollable -->
            <div style="max-height: 600px; overflow-y: auto;">
                @foreach($transactions as $tx)
                    <div class="card mb-2 {{ $tx->type == 'income' ? 'border-success' : 'border-danger' }}">
                        <div class="card-body">
                            <h5>{{ $tx->category->name }}
                                <span class="{{ $tx->type == 'income' ? 'text-success' : 'text-danger' }}">
                                    ({{ $tx->type == 'income' ? 'Pemasukan' : 'Pengeluaran' }})
                                </span>
                            </h5>
                            <p>Jumlah: Rp{{ number_format($tx->amount, 2) }}</p>
                            <p>Tanggal: {{ \Carbon\Carbon::parse($tx->date)->format('d M Y') }}</p>
                            <a href="{{ route('transactions.edit', $tx->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('transactions.delete', $tx->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Apakah kamu yakin ingin menghapus transaksi ini?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $transactions->links() }}
            </div>
        </div>

        <!-- Kolom Grafik -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <canvas id="transactionChart" width="400" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    //menampilkan grafik
    const chartLabels = JSON.parse(`{!! json_encode($chartLabels) !!}`);
    const incomeData = JSON.parse(`{!! json_encode($incomeData) !!}`);
    const expenseData = JSON.parse(`{!! json_encode($expenseData) !!}`);

    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('transactionChart').getContext('2d');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: chartLabels,
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: incomeData,
                        backgroundColor: 'rgba(40, 167, 69, 0.7)',
                    },
                    {
                        label: 'Pengeluaran',
                        data: expenseData,
                        backgroundColor: 'rgba(220, 53, 69, 0.7)',
                    },
                ],
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true },
                },
            },
        });
    });
</script>
@endpush
