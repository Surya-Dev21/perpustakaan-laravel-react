import './bootstrap';
import Chart from 'chart.js/auto';

document.addEventListener('alpine:init', () => {
    window.Alpine.data('liveClock', () => ({
        time: '',
        timer: null,

        init() {
            const tick = () => {
                this.time = new Date().toLocaleString('id-ID', {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                });
            };

            tick();
            this.timer = setInterval(tick, 1000);
        },

        destroy() {
            clearInterval(this.timer);
        },
    }));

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
});
