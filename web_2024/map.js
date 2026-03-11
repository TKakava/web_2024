document.addEventListener('DOMContentLoaded', function () {
    const map = L.map('map').setView([38.2466, 21.7346], 12);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    $.ajax({
        url: 'get_map_data.php',
        method: 'GET',
        dataType: 'json',
        success: function (data) {
            console.log('Loaded data:', data); // Check the data in the console

            // Add markers for vehicles
            data.vehicles.forEach(vehicle => {
                const lat = parseFloat(vehicle.latitude);
                const lng = parseFloat(vehicle.longitude);

                if (!isNaN(lat) && !isNaN(lng)) {
                    L.marker([lat, lng], {
                        icon: L.icon({
                            iconUrl: vehicle.status === 'available' ? 'green_marker.png' : 'red_marker.png',
                            iconSize: [25, 41],
                            iconAnchor: [12, 41],
                            popupAnchor: [1, -34]
                        })
                    }).addTo(map)
                      .bindPopup(`
                          <h4>Όχημα: ${vehicle.username}</h4>
                          <p>Φορτίο: ${vehicle.load_capacity}</p>
                          <p>Κατάσταση: ${vehicle.status}</p>
                          <p>Ενεργές Εργασίες: ${vehicle.active_tasks || '0'}</p>
                      `);
                } else {
                    console.warn('Invalid vehicle coordinates:', vehicle);
                }
            });

            // Add markers for requests
            data.requests.forEach(request => {
                const lat = parseFloat(request.latitude);
                const lng = parseFloat(request.longitude);

                if (!isNaN(lat) && !isNaN(lng)) {
                    L.marker([lat, lng], {
                        icon: L.icon({
                            iconUrl: 'yellow_marker.png',
                            iconSize: [25, 41],
                            iconAnchor: [12, 41],
                            popupAnchor: [1, -34]
                        })
                    }).addTo(map)
                      .bindPopup(`
                          <h4>Αίτημα</h4>
                          <p>Πολίτης: ${request.citizen_name}</p>
                          <p>Τηλέφωνο: ${request.citizen_phone}</p>
                          <p>Είδος: ${request.item_name} - Ποσότητα: ${request.quantity}</p>
                          <p>Ημερομηνία Καταχώρησης: ${new Date(request.created_at).toLocaleString() || 'N/A'}</p>
                          <p>Ημερομηνία Ανάθεσης: ${request.assigned_at ? new Date(request.assigned_at).toLocaleString() : 'N/A'}</p>
                      `);
                } else {
                    console.warn('Invalid request coordinates:', request);
                }
            });

            // Add markers for offers
            data.offers.forEach(offer => {
                const lat = parseFloat(offer.latitude);
                const lng = parseFloat(offer.longitude);

                if (!isNaN(lat) && !isNaN(lng)) {
                    L.marker([lat, lng], {
                        icon: L.icon({
                            iconUrl: 'blue_marker.png', // Different color for offers
                            iconSize: [25, 41],
                            iconAnchor: [12, 41],
                            popupAnchor: [1, -34]
                        })
                    }).addTo(map)
                      .bindPopup(`
                          <h4>Αίτημα</h4>
                          <p>Πολίτης: ${offer.citizen_name}</p>
                          <p>Τηλέφωνο: ${offer.citizen_phone}</p>
                          <p>Είδος: ${offer.item_name} - Ποσότητα: ${offer.quantity}</p>
                          <p>Ημερομηνία Καταχώρησης: ${new Date(offer.created_at).toLocaleString() || 'N/A'}</p>
                          <p>Ημερομηνία Ανάθεσης: ${offer.assigned_at ? new Date(offer.assigned_at).toLocaleString() : 'N/A'}</p>
                      `);
                } else {
                    console.warn('Invalid offer coordinates:', offer);
                }
            });
        },
        error: function (error) {
            console.error('Σφάλμα κατά την ανάκτηση των δεδομένων:', error);
        }
    });
});
