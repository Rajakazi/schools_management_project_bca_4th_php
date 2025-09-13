document.addEventListener('DOMContentLoaded', function() {
    const canvas = document.getElementById('myChart');

    if (!canvas) {
        console.error("Canvas element #myChart not found!");
        return;
    }

    const ctx = canvas.getContext('2d');

    new Chart(ctx, {
        type: 'bar', // bar, line, pie
        data: {
            labels: ['Class 1', 'Class 2', 'Class 3', 'Class 4', 'Class 5'],
            datasets: [{
                label: 'Attendance (%)',
                data: [90, 85, 80, 95, 88],
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: true, position: 'top' },
                title: { display: true, text: 'Class-wise Attendance' }
            },
            scales: { y: { beginAtZero: true, max: 100 } }
        }
    });
});
