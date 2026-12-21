//
import Chart from 'chart.js/auto';

const canvas = document.getElementById('statusChart');

if (canvas) {
    const labels = JSON.parse(canvas.dataset.labels);
    const values = JSON.parse(canvas.dataset.values);
    const statusIds = JSON.parse(canvas.dataset.statusIds);

    const statusChart = new Chart(canvas, {
        type: 'bar',

        data: {
            labels: labels,

            datasets: [{
                label: 'Satellites',
                data: values,

                backgroundColor: [
                    '#4ade80',
                    '#FBBF24',
                    '#94A3B8'
                ]
            }]
        },

        
        options: {            
            responsive: true,
            indexAxis: 'y',
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                }
            },

            scales: {
            x: {
                display: false
            },

            y: {
                ticks: {
                    color: '#d4e3f7',
                    font: {
                        size: (context) => window.innerWidth * 0.015,
                        weight: '500'
                    }
                },
                grid: {
                    display: false
                },
            }
        },

            onClick: (event, elements) => {
                if (elements.length > 0) {
                    const index = elements[0].index;
                    const statusId = statusIds[index];

                    window.location.href = `/satellites/status/${statusId}`;
                }
            }
        }
    });
}