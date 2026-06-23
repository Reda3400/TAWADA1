<script setup lang="ts">
import { ref, onMounted, onUnmounted, watch } from 'vue';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

const props = defineProps<{
    routePoints?: Array<[number, number]>;
}>();

const mapContainer = ref<HTMLElement | null>(null);
let map: L.Map | null = null;
let polyline: L.Polyline | null = null;
let markers: L.Marker[] = [];

onMounted(() => {
    if (!mapContainer.value) return;

    // Default center to Morocco
    map = L.map(mapContainer.value).setView([31.7917, -7.0926], 6);

    L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; OpenStreetMap contributors &copy; CARTO',
        subdomains: 'abcd',
        maxZoom: 20
    }).addTo(map);

    // Fix leaflet marker icon issue in Vite
    delete (L.Icon.Default.prototype as any)._getIconUrl;
    L.Icon.Default.mergeOptions({
        iconRetinaUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon-2x.png',
        iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
        shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
    });

    if (props.routePoints && props.routePoints.length > 0) {
        drawRoute(props.routePoints);
    }
});

watch(() => props.routePoints, (newPoints) => {
    if (newPoints && newPoints.length > 0) {
        drawRoute(newPoints);
    }
}, { deep: true });

function drawRoute(points: Array<[number, number]>) {
    if (!map) return;

    // Clear old
    if (polyline) map.removeLayer(polyline);
    markers.forEach(m => map!.removeLayer(m));
    markers = [];

    // Draw lines
    polyline = L.polyline(points, { color: '#0085CC', weight: 4, opacity: 0.8 }).addTo(map);
    
    // Draw markers
    points.forEach((pt, idx) => {
        const marker = L.marker(pt).addTo(map!);
        marker.bindPopup(`Stop ${idx + 1}`);
        markers.push(marker);
    });

    map.fitBounds(polyline.getBounds(), { padding: [50, 50] });
}

onUnmounted(() => {
    if (map) map.remove();
});
</script>

<template>
    <div ref="mapContainer" class="w-full h-full rounded-2xl shadow-lg border border-[#0F172A]/10 overflow-hidden"></div>
</template>
