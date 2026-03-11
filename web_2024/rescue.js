// Δημιουργία χάρτη OpenStreetMap
const map = L.map('map').setView([37.9838, 23.7275], 13); // Κεντρική θέση

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
}).addTo(map);

let baseLocation = [37.9838, 23.7275]; // Τοποθεσία της βάσης
let rescuerLocation = [37.9840, 23.7280]; // Αρχική τοποθεσία διασώστη

// Προσθήκη marker για τη βάση
let baseMarker = L.marker(baseLocation).addTo(map).bindPopup('Βάση');
let rescuerMarker = L.marker(rescuerLocation, { draggable: true }).addTo(map).bindPopup('Εσύ');

// Ενεργοποίηση κουμπιών φόρτωσης/εκφόρτωσης αν ο διασώστης είναι κοντά στη βάση
function checkProximity() {
    let distance = map.distance(rescuerMarker.getLatLng(), baseMarker.getLatLng());
    document.getElementById('load-items').disabled = distance > 100; // Ενεργοποιείται αν η απόσταση είναι <= 100 μέτρα
    document.getElementById('unload-items').disabled = distance > 100;
}

rescuerMarker.on('moveend', checkProximity);

// Φόρτωση ειδών στο όχημα
$('#load-items').on('click', function () {
    // AJAX για φόρτωση από την αποθήκη στο όχημα
    $.ajax({
        url: 'load_items.php',
        method: 'POST',
        data: new FormData($('#load-form')[0]),
        processData: false,
        contentType: false,
        success: function (response) {
            if (response.success) {
                alert('Επιτυχής φόρτωση ειδών στο όχημα!');
            } else {
                alert('Σφάλμα: ' + response.message);
            }
        },
        dataType: 'json'
    });
});

// Εκφόρτωση ειδών από το όχημα
$('#unload-items').on('click', function () {
    // AJAX για εκφόρτωση από το όχημα στην αποθήκη
    $.ajax({
        url: 'unload_items.php',
        method: 'POST',
        data: { rescuerId: 1 }, // Προσαρμόστε με το ID του διασώστη
        success: function (response) {
            if (response.success) {
                alert('Επιτυχής εκφόρτωση ειδών στην αποθήκη!');
            } else {
                alert('Σφάλμα: ' + response.message);
            }
        },
        dataType: 'json'
    });
});

// Προβολή αιτημάτων στον χάρτη
function displayRequests() {
    $.ajax({
        url: 'get_requests.php',
        method: 'GET',
        success: function (data) {
            data.requests.forEach(request => {
                L.marker([request.latitude, request.longitude]).addTo(map)
                    .bindPopup(`<b>Αίτημα από:</b> ${request.citizen_name}<br>
                                <b>Τηλ.:</b> ${request.citizen_phone}<br>
                                <b>Είδος:</b> ${request.item_name}<br>
                                <b>Ποσότητα:</b> ${request.quantity}`);
            });
        }
    });
}

// Προβολή προσφορών στον χάρτη
function displayOffers() {
    $.ajax({
        url: 'get_offers.php',
        method: 'GET',
        success: function (data) {
            data.offers.forEach(offer => {
                L.marker([offer.latitude, offer.longitude]).addTo(map)
                    .bindPopup(`<b>Προσφορά από:</b> ${offer.citizen_name}<br>
                                <b>Τηλ.:</b> ${offer.citizen_phone}<br>
                                <b>Είδος:</b> ${offer.item_name}<br>
                                <b>Ποσότητα:</b> ${offer.quantity}`);
            });
        }
    });
}

// Εφαρμογή φίλτρων
$('#filter-requests').on('click', displayRequests);
$('#filter-offers').on('click', displayOffers);

// Προβολή των tasks του διασώστη
function loadTasks() {
    $.ajax({
        url: 'get_tasks.php',
        method: 'GET',
        data: { rescuerId: 1 }, // Προσαρμόστε με το ID του διασώστη
        success: function (data) {
            const taskList = document.getElementById('task-list');
            taskList.innerHTML = '';
            data.tasks.forEach(task => {
                let li = document.createElement('li');
                li.innerHTML = `${task.citizen_name} - ${task.item_name} (${task.quantity}) 
                                <button onclick="completeTask(${task.id})">Ολοκληρώθηκε</button> 
                                <button onclick="cancelTask(${task.id})">Ακύρωση</button>`;
                taskList.appendChild(li);
            });
        }
    });
}

// Handle vehicle popup
document.addEventListener('DOMContentLoaded', function() {
    const popup = document.getElementById('vehicle-popup');
    const closePopupBtn = document.getElementById('close-popup');
    const loadForm = document.getElementById('load-form');
    const loadBtn = document.getElementById('load-btn');
    const warehouseItemsContainer = document.getElementById('warehouse-items');

    // Open the popup
    document.getElementById('my-vehicle').addEventListener('click', function() {
        popup.classList.add('active');
        loadWarehouseItems();
    });

    // Close the popup
    closePopupBtn.addEventListener('click', function() {
        popup.classList.remove('active');
    });

    // Load warehouse items into the popup
    function loadWarehouseItems() {
        $.ajax({
            url: 'get_warehouse_items.php',
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                warehouseItemsContainer.innerHTML = '';
                data.items.forEach(item => {
                    const itemDiv = document.createElement('div');
                    itemDiv.innerHTML = `
                        <label for="item-${item.id}">${item.item_name}</label>
                        <input type="number" id="item-${item.id}" name="item-${item.id}" value="0" min="0" max="${item.quantity}">
                    `;
                    warehouseItemsContainer.appendChild(itemDiv);
                });
            }
        });
    }

    // Handle loading items
    loadBtn.addEventListener('click', function() {
        const formData = new FormData(loadForm);
        $.ajax({
            url: 'load_items.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    alert('Η φόρτωση ολοκληρώθηκε επιτυχώς.');
                    popup.classList.remove('active');
                } else {
                    alert('Σφάλμα: ' + response.message);
                }
            },
            dataType: 'json'
        });
    });
});

// Λήψη των tasks κατά την έναρξη
loadTasks();
