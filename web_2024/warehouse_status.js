// warehouse_status.js
document.getElementById('filter-form').addEventListener('submit', function(event) {
    event.preventDefault();
    const category = document.getElementById('category-filter').value;
    fetchWarehouseData(category);
});

function fetchWarehouseData(category) {
    fetch(`get_warehouse_data.php?category=${category}`)
        .then(response => response.json())
        .then(data => {
            const tableBody = document.querySelector('#warehouse-table tbody');
            tableBody.innerHTML = '';

            data.forEach(item => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${item.category_name}</td>
                    <td>${item.item_name}</td>
                    <td>${item.quantity}</td>
                    <td>${item.location === 'warehouse' ? 'Αποθήκη' : 'Όχημα'}</td>
                    <td>${item.vehicle_name || '-'}</td>
                `;
                tableBody.appendChild(row);
            });
        });
}

// Αρχική φόρτωση δεδομένων χωρίς φίλτρο
fetchWarehouseData('all');
