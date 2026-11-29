document.addEventListener('DOMContentLoaded', () => {
    const dailyCanvas = document.getElementById('dailySalesChart');
    if (dailyCanvas) {
        new Chart(dailyCanvas, {
            type: 'bar',
            data: {
                labels: JSON.parse(dailyCanvas.dataset.labels || '[]'),
                datasets: [{
                    label: 'Revenue (RSD)',
                    data: JSON.parse(dailyCanvas.dataset.values || '[]'),
                    backgroundColor: '#059669',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    }

    const categoryCanvas = document.getElementById('categoryChart');
    if (categoryCanvas) {
        new Chart(categoryCanvas, {
            type: 'bar',
            data: {
                labels: JSON.parse(categoryCanvas.dataset.labels || '[]'),
                datasets: [{
                    label: 'Revenue (RSD)',
                    data: JSON.parse(categoryCanvas.dataset.values || '[]'),
                    backgroundColor: '#10b981',
                    borderRadius: 6
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { x: { beginAtZero: true } }
            }
        });
    }
});