<?php $__env->startSection('title', 'Localización'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white rounded-lg shadow-md p-6">
    <h2 class="text-2xl font-bold mb-6">Mapa de Estaciones</h2>
    
    <div id="map" class="w-full h-96 bg-gray-200 rounded-lg mb-4"></div>
    
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead>
                <tr>
                    <th class="py-2 px-4 border-b">Estación</th>
                    <th class="py-2 px-4 border-b">Alias</th>
                    <th class="py-2 px-4 border-b">Coordenadas</th>
                </tr>
            </thead>
            <tbody id="stationsTable">
                <!-- Los datos se cargarán via JavaScript -->
            </tbody>
        </table>
    </div>
</div>

<?php $__env->startSection('scripts'); ?>
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<!-- Leaflet JavaScript -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
let map;
let markers = [];

document.addEventListener('DOMContentLoaded', function() {
    initializeMap();
    loadStations();
});

function initializeMap() {
    // Inicializar mapa centrado en Colombia
    map = L.map('map').setView([4.5709, -74.2973], 6);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);
}

async function loadStations() {
    try {
        const response = await fetch('/locations/data');
        const stations = await response.json();
        
        updateStationsTable(stations);
        plotStationsOnMap(stations);
    } catch (error) {
        console.error('Error loading stations:', error);
    }
}

function updateStationsTable(stations) {
    const tableBody = document.getElementById('stationsTable');
    tableBody.innerHTML = '';
    
    stations.forEach(station => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td class="py-2 px-4 border-b">${station.stname}</td>
            <td class="py-2 px-4 border-b">${station.stalias}</td>
            <td class="py-2 px-4 border-b">${station.stxx}, ${station.styy}, ${station.stzz}</td>
        `;
        tableBody.appendChild(row);
    });
}

function plotStationsOnMap(stations) {
    // Limpiar marcadores anteriores
    markers.forEach(marker => map.removeLayer(marker));
    markers = [];
    
    stations.forEach(station => {
        // Usar styy como latitud y stxx como longitud
        const marker = L.marker([station.styy, station.stxx])
            .addTo(map)
            .bindPopup(`
                <strong>${station.stname}</strong><br>
                ${station.stalias}<br>
                Coord: ${station.stxx}, ${station.styy}, ${station.stzz}
            `);
        
        markers.push(marker);
    });
    
    // Ajustar el mapa para mostrar todos los marcadores
    if (markers.length > 0) {
        const group = new L.featureGroup(markers);
        map.fitBounds(group.getBounds().pad(0.1));
    }
}
</script>
<?php $__env->stopSection(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/rasdis/resources/views/locations/index.blade.php ENDPATH**/ ?>