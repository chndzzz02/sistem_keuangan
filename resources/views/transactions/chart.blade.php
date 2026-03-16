@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Grafik Transaksi Bulanan</h2>

    <div class="card">
        <div class="card-body" style="position: relative; height: 450px; padding: 20px;">
            <canvas id="transactionChart" style="height: 100% !important;"></canvas>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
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
            maintainAspectRatio: false, 
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function (value) {
                            return 'Rp' + value.toLocaleString('id-ID');
                        }
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function (context) {
                            let label = context.dataset.label || '';
                            if (label) label += ': ';
                            if (context.parsed.y !== null) {
                                label += 'Rp' + context.parsed.y.toLocaleString('id-ID');
                            }
                            return label;
                        }
                    }
                }
            }
        }
    });
});
</script>
@endpush
