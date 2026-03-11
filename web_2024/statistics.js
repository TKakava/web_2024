// statistics.js
const ctx = document.getElementById('statsChart').getContext('2d');

// Ανάκτηση δεδομένων για τα στατιστικά
fetch('get_statistics_data.php')
    .then(response => response.json())
    .then(data => {
        const chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: data.dates,
                datasets: [
                    {
                        label: 'Νέα Αιτήματα',
                        data: data.newRequests,
                        borderColor: 'blue',
                        fill: false
                    },
                    {
                        label: 'Διεκπεραιωμένα Αιτήματα',
                        data: data.completedRequests,
                        borderColor: 'green',
                        fill: false
                    }
                ]
            }
        });
    });
