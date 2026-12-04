import Chart from 'chart.js/auto';

const charts = [];

function makeChart(canvas, type, label, rows) {
    return new Chart(canvas, {
        type,
        data: {
            labels: rows.map((row) => row.label),
            datasets: [
                {
                    label,
                    data: rows.map((row) => row.total),
                    backgroundColor: type === 'bar' ? '#2554c7' : 'rgba(37, 84, 199, 0.12)',
                    borderColor: '#2554c7',
                    borderWidth: 2,
                    fill: type === 'line',
                    tension: 0.35,
                    pointRadius: type === 'line' ? 3 : 0,
                },
            ],
        },
        options: {
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 },
                },
            },
        },
    });
}

const loanEl = document.getElementById('loan-chart');
if (loanEl) {
    charts.push(makeChart(loanEl, 'bar', 'Peminjaman', JSON.parse(loanEl.dataset.series)));
}

const visitorEl = document.getElementById('visitor-chart');
if (visitorEl) {
    const visitorChart = makeChart(visitorEl, 'line', 'Pengunjung', JSON.parse(visitorEl.dataset.weekly));
    charts.push(visitorChart);

    const filter = document.getElementById('visitor-filter');
    filter?.addEventListener('change', (event) => {
        const rows = JSON.parse(visitorEl.dataset[event.target.value]);
        visitorChart.data.labels = rows.map((row) => row.label);
        visitorChart.data.datasets[0].data = rows.map((row) => row.total);
        visitorChart.update();
    });
}

function applyTheme() {
    const dark = document.documentElement.classList.contains('dark');
    const text = dark ? '#e5e7eb' : '#374151';
    const grid = dark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(0, 0, 0, 0.06)';

    charts.forEach((chart) => {
        Object.assign(chart.options.scales, {
            x: {
                ticks: { color: text },
                grid: { display: false },
            },
            y: {
                beginAtZero: true,
                ticks: { color: text, precision: 0 },
                grid: { color: grid },
            },
        });

        if (chart.options.plugins?.legend) {
            chart.options.plugins.legend.labels = { color: text };
        }

        chart.update();
    });
}

applyTheme();
window.addEventListener('theme-changed', applyTheme);
