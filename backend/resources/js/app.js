import './bootstrap';
import Chart from 'chart.js/auto';

document.addEventListener('alpine:init', () => {
    window.Alpine.data('lineChart', ({ labels, values, label = '' }) => ({
        chart: null,

        init() {
            this.chart = new Chart(this.$refs.canvas, {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        label,
                        data: values,
                        borderColor: '#0b248a',
                        backgroundColor: 'rgba(11, 36, 138, 0.12)',
                        fill: true,
                        tension: 0.35,
                        pointRadius: 3,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0 },
                            grid: { color: 'rgba(0, 0, 0, 0.06)' },
                        },
                        x: { grid: { display: false } },
                    },
                },
            });
        },

        destroy() {
            this.chart?.destroy();
        },
    }));

    window.Alpine.data('barChart', ({ labels, values, label = '' }) => ({
        chart: null,

        init() {
            this.chart = new Chart(this.$refs.canvas, {
                type: 'bar',
                data: {
                    labels,
                    datasets: [{
                        label,
                        data: values,
                        backgroundColor: '#0b248a',
                        borderRadius: 4,
                    }],
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: { precision: 0 },
                            grid: { color: 'rgba(0, 0, 0, 0.06)' },
                        },
                        y: { grid: { display: false } },
                    },
                },
            });
        },

        destroy() {
            this.chart?.destroy();
        },
    }));
});
