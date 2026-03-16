document.addEventListener("DOMContentLoaded", function () {
    const ctx = document.getElementById("transactionChart").getContext("2d");

    new Chart(ctx, {
        type: "bar",
        data: {
            labels: chartLabels,
            datasets: [
                {
                    label: "Pemasukan",
                    data: incomeData,
                    backgroundColor: "rgba(40, 167, 69, 0.7)",
                },
                {
                    label: "Pengeluaran",
                    data: expenseData,
                    backgroundColor: "rgba(220, 53, 69, 0.7)",
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                },
            },
        },
    });
});
