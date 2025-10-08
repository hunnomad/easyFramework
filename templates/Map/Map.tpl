{* templates/Map/Map.tpl *}
<div class="card">
  <div class="card-header">
    <i class="fa-solid fa-map"></i> Térkép (Leaflet + OSM)
  </div>
  <div class="card-body p-0">
    <div id="map" style="height: 520px;"></div>
  </div>
</div>

{* Leaflet CSS/JS (CDN) *}
<link
  rel="stylesheet"
  href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
  integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
  crossorigin=""
/>
<script
  src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
  integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
  crossorigin=""
  defer
></script>

{* Init script *}
{literal}
<script defer>
document.addEventListener('DOMContentLoaded', function () {
  // Alapnézet: Budapest
  const center = [47.4979, 19.0402];
  const map = L.map('map', {
    center,
    zoom: 12,
    zoomControl: true
  });

  // OSM tile layer
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution:
      '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> közreműködők'
  }).addTo(map);

  // Marker + popup
  L.marker(center).addTo(map)
    .bindPopup('<b>Budapest</b><br>Üdv a térképen!')
    .openPopup();

  // Ha kártyában/tab-ban lenne, néha érdemes később újraméretezni:
  setTimeout(() => map.invalidateSize(), 100);
});
</script>
{/literal}