<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { ref, computed, onMounted, onUnmounted } from 'vue';
import axiosClient from '@/axios';

const GOOGLE_API_KEY = import.meta.env.VITE_GOOGLE_MAP_API;
const CENTER = { lat: 7.3303, lng: 80.4788 };

// ── API-fetched destinations ───────────────────────────────────────────────────
const destinations     = ref([]);
const destinationsLoading = ref(true);
const destinationsError   = ref(null);

// Only places that have coordinates can be placed on the map
const mappablePlaces = computed(() =>
  destinations.value.filter(d => d.lat != null && d.lng != null)
);

// ── POIs (static — infrastructure doesn't change via admin) ───────────────────
const pois = [
  { name: 'District Hospital Rambukkana', lat: 7.3108, lng: 80.3925, type: 'hospital', info: 'Nearest district hospital • Emergency services' },
  { name: 'Teaching Hospital Kandy',      lat: 7.2916, lng: 80.6337, type: 'hospital', info: 'Major referral hospital • 24 hrs emergency' },
  { name: 'Base Hospital Kegalle',        lat: 7.2527, lng: 80.3464, type: 'hospital', info: 'Base hospital • Emergency & OPD services' },
  { name: 'Rambukkana Railway Station',   lat: 7.3210, lng: 80.3900, type: 'railway',  info: 'Main line • Colombo–Kandy route' },
  { name: 'Kadugannawa Railway Station',  lat: 7.2578, lng: 80.5208, type: 'railway',  info: 'Colombo–Badulla highland line' },
  { name: 'Ihalakotte Railway Station',   lat: 7.2920, lng: 80.4530, type: 'railway',  info: 'Nearest station to Meeyan Ella' },
  { name: 'Rambukkana Bus Stand',         lat: 7.3195, lng: 80.3910, type: 'bus',      info: 'Inter-city & local routes' },
  { name: 'Kadugannawa Bus Stand',        lat: 7.2569, lng: 80.5189, type: 'bus',      info: 'Local & express services' },
  { name: 'Hatharaliyadda Bus Stop',      lat: 7.3303, lng: 80.4788, type: 'bus',      info: 'Local village bus stop' },
  { name: 'Fuel Station – Hatharaliyadda', lat: 7.3315, lng: 80.4795, type: 'fuel',   info: 'MPCS fuel station on Galagedara–Rambukkana Rd' },
  { name: 'Fuel Station – Rambukkana',   lat: 7.3188, lng: 80.3920, type: 'fuel',     info: 'Lanka IOC service station' },
  { name: 'Fuel Station – Kadugannawa',  lat: 7.2590, lng: 80.5195, type: 'fuel',     info: 'Ceylon Petroleum fuel station' },
];

// ── Config ────────────────────────────────────────────────────────────────────
const catColor = {
  'Nature':           '#16a34a',
  'Nature/Adventure': '#15803d',
  'Wildlife':         '#ea580c',
  'Religious':        '#7c3aed',
  'History':          '#b45309',
  'Industrial':       '#0369a1',
};

const poiSvgPaths = {
  hospital: 'M19 3H5a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2V5a2 2 0 00-2-2zm-7 14v-4H8v-2h4V7h2v4h4v2h-4v4h-2z',
  railway:  'M4 15.5A3.5 3.5 0 007.5 19h9a3.5 3.5 0 003.5-3.5V8a4 4 0 00-4-4h-8a4 4 0 00-4 4v7.5zM8 5h8a2 2 0 012 2v5H6V7a2 2 0 012-2zm-2 9a2 2 0 104 0 2 2 0 00-4 0zm8 0a2 2 0 104 0 2 2 0 00-4 0zM5 21l2-2h10l2 2',
  bus:      'M4 16c0 .88.39 1.67 1 2.22V20a1 1 0 001 1h1a1 1 0 001-1v-1h8v1a1 1 0 001 1h1a1 1 0 001-1v-1.78A2.99 2.99 0 0020 16V6c0-3.5-3.58-4-8-4S4 2.5 4 6v10zm3.5 1a1.5 1.5 0 110-3 1.5 1.5 0 010 3zm9 0a1.5 1.5 0 110-3 1.5 1.5 0 010 3zM6 6h12v5H6V6z',
  fuel:     'M19.77 7.23l.01-.01-3.72-3.72L15 4.56l2.11 2.11c-.94.36-1.61 1.26-1.61 2.33a2.5 2.5 0 002.5 2.5c.36 0 .69-.08 1-.21v7.21a1 1 0 01-2 0V14a2 2 0 00-2-2h-1V5a2 2 0 00-2-2H6a2 2 0 00-2 2v16h10v-7.5h1.5v5a2.5 2.5 0 005 0V9c0-.69-.28-1.32-.73-1.77zM18 10a1 1 0 110-2 1 1 0 010 2zM6 9V5.5h6V9H6z',
};

const poiConfig = {
  hospital: { color: '#dc2626', svgPath: poiSvgPaths.hospital, label: 'Hospitals' },
  railway:  { color: '#1d4ed8', svgPath: poiSvgPaths.railway,  label: 'Railway Stations' },
  bus:      { color: '#0891b2', svgPath: poiSvgPaths.bus,      label: 'Bus Stands' },
  fuel:     { color: '#ca8a04', svgPath: poiSvgPaths.fuel,     label: 'Fuel Stations' },
};

// ── Map state ─────────────────────────────────────────────────────────────────
const visibleLayers = ref({ destinations: true, hospital: true, railway: true, bus: true, fuel: true });

let googleMap    = null;
let markerSets   = {};
let infoWindow   = null;
let radiusCircle = null;

// ── Helpers ───────────────────────────────────────────────────────────────────
function pinSvg(color, label) {
  return `data:image/svg+xml;charset=utf-8,${encodeURIComponent(`
    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="48" viewBox="0 0 36 48">
      <path d="M18 0C8.059 0 0 8.059 0 18c0 13.5 18 30 18 30S36 31.5 36 18C36 8.059 27.941 0 18 0z"
        fill="${color}" stroke="white" stroke-width="1.5"/>
      <circle cx="18" cy="18" r="10" fill="white" fill-opacity="0.25"/>
      <text x="18" y="23" text-anchor="middle" font-size="13" font-family="Arial,sans-serif"
        font-weight="700" fill="white">${label}</text>
    </svg>`)}`;
}

function circleSvg(color, svgPath) {
  return `data:image/svg+xml;charset=utf-8,${encodeURIComponent(`
    <svg xmlns="http://www.w3.org/2000/svg" width="38" height="38" viewBox="0 0 38 38">
      <circle cx="19" cy="19" r="18" fill="${color}" stroke="white" stroke-width="2"/>
      <g transform="translate(7, 7)">
        <path d="${svgPath}" fill="white" stroke="none"/>
      </g>
    </svg>`)}`;
}

function destInfoContent(d, color, index) {
  const feeText        = d.entry_fee       ? d.entry_fee.split('\n')[0].split('.')[0]       : 'Free';
  const hoursText      = d.opening_times   ? d.opening_times.split('.')[0]                  : 'Check locally';
  const difficultyText = d.trail_difficulty ?? '—';

  return `<div style="font-family:Inter,system-ui,sans-serif;width:230px;border-radius:10px;overflow:hidden;box-shadow:0 4px 16px rgba(0,0,0,.15)">
    <div style="background:${color};padding:10px 14px">
      <strong style="color:#fff;font-size:13px;line-height:1.4;display:block">${d.name}</strong>
      <span style="color:rgba(255,255,255,.75);font-size:11px">${d.category?.category_name ?? ''}</span>
    </div>
    <div style="padding:10px 14px;background:#fff;font-size:12px;color:#374151;line-height:1.8">
      <div style="display:flex;align-items:center;gap:6px;margin-bottom:2px">
        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#6b7280" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0">
          <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
        </svg>
        <span><b>Hours:</b> ${hoursText}</span>
      </div>
      <div style="display:flex;align-items:center;gap:6px;margin-bottom:2px">
        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#6b7280" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0">
          <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/>
        </svg>
        <span><b>Entry:</b> ${feeText}</span>
      </div>
      <div style="display:flex;align-items:center;gap:6px">
        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#6b7280" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0">
          <path d="M3 17l4-8 4 4 3-6 4 10"/><path d="M3 21h18"/>
        </svg>
        <span><b>Difficulty:</b> ${difficultyText}</span>
      </div>
    </div>
    <div style="padding:8px 14px 12px;background:#fff">
      <a href="/destinations/${d.slug}"
        style="background:${color};color:#fff;padding:5px 14px;border-radius:20px;font-size:11px;font-weight:700;text-decoration:none;display:inline-block">
        View Details →
      </a>
    </div>
  </div>`;
}

function poiInfoContent(poi, cfg) {
  return `<div style="font-family:Inter,system-ui,sans-serif;width:210px;border-radius:10px;overflow:hidden;box-shadow:0 4px 16px rgba(0,0,0,.15)">
    <div style="background:${cfg.color};padding:9px 14px">
      <strong style="color:#fff;font-size:12px">${poi.name}</strong>
    </div>
    <div style="padding:9px 14px;background:#fff;font-size:12px;color:#374151">${poi.info}</div>
  </div>`;
}

// ── Load Google Maps SDK ──────────────────────────────────────────────────────
function loadGoogleMaps() {
  return new Promise((resolve, reject) => {
    if (window.google?.maps) { resolve(); return; }
    const script = document.createElement('script');
    script.src = `https://maps.googleapis.com/maps/api/js?key=${GOOGLE_API_KEY}&libraries=geometry`;
    script.async = true;
    script.defer = true;
    script.onload = resolve;
    script.onerror = reject;
    document.head.appendChild(script);
  });
}

// ── Build map markers from fetched data ───────────────────────────────────────
function buildDestinationMarkers() {
  if (!googleMap || !window.google?.maps) return;
  const G = window.google.maps;

  // Clear any previously placed destination markers
  (markerSets.destinations ?? []).forEach(m => m.setMap(null));

  markerSets.destinations = mappablePlaces.value.map((d, i) => {
    const color  = catColor[d.category?.category_name] ?? '#16a34a';
    const marker = new G.Marker({
      position: { lat: parseFloat(d.lat), lng: parseFloat(d.lng) },
      title: d.name,
      icon: { url: pinSvg(color, String(i + 1)), scaledSize: new G.Size(36, 48), anchor: new G.Point(18, 48) },
      map: visibleLayers.value.destinations ? googleMap : null,
    });
    marker.addListener('click', () => {
      infoWindow.setContent(destInfoContent(d, color, i + 1));
      infoWindow.open(googleMap, marker);
    });
    return marker;
  });
}

// ── Build full map ────────────────────────────────────────────────────────────
async function initMap() {
  await loadGoogleMaps();
  const G = window.google.maps;

  googleMap = new G.Map(document.getElementById('google-map'), {
    center: CENTER,
    zoom: 11,
    mapTypeId: 'roadmap',
    mapTypeControl: true,
    mapTypeControlOptions: { position: G.ControlPosition.TOP_RIGHT },
    fullscreenControl: true,
    streetViewControl: false,
    styles: [
      { featureType: 'poi', elementType: 'labels', stylers: [{ visibility: 'off' }] },
    ],
  });

  infoWindow = new G.InfoWindow({ pixelOffset: new G.Size(0, -4) });

  // 25 km radius circle
  radiusCircle = new G.Circle({
    map: googleMap,
    center: CENTER,
    radius: 25000,
    strokeColor: '#00ed64',
    strokeOpacity: 0.7,
    strokeWeight: 2,
    fillColor: '#00ed64',
    fillOpacity: 0.05,
  });

  // Centre pin (Hatharaliyadda)
  new G.Marker({
    map: googleMap,
    position: CENTER,
    title: 'Hatharaliyadda',
    icon: { url: circleSvg('#0f172a', 'M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 010-5 2.5 2.5 0 010 5z'), scaledSize: new G.Size(40, 40), anchor: new G.Point(20, 20) },
    zIndex: 999,
  }).addListener('click', () => {
    infoWindow.setContent(`<div style="font-family:Inter,sans-serif;padding:4px 2px;display:flex;align-items:center;gap:6px">
      <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="#0f172a" style="flex-shrink:0">
        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 010-5 2.5 2.5 0 010 5z"/>
      </svg>
      <div>
        <strong style="font-size:13px;color:#0f172a;display:block">Hatharaliyadda</strong>
        <span style="font-size:11px;color:#6b7280">Trip planning centre point</span>
      </div>
    </div>`);
    infoWindow.setPosition(CENTER);
    infoWindow.open(googleMap);
  });

  // ── Destination markers (from API) ────────────────────────────────────────
  buildDestinationMarkers();

  // ── POI markers (static) ──────────────────────────────────────────────────
  ['hospital', 'railway', 'bus', 'fuel'].forEach(type => {
    const cfg = poiConfig[type];
    markerSets[type] = pois.filter(p => p.type === type).map(poi => {
      const marker = new G.Marker({
        position: { lat: poi.lat, lng: poi.lng },
        title: poi.name,
        icon: { url: circleSvg(cfg.color, cfg.svgPath), scaledSize: new G.Size(38, 38), anchor: new G.Point(19, 19) },
        map: visibleLayers.value[type] ? googleMap : null,
      });
      marker.addListener('click', () => {
        infoWindow.setContent(poiInfoContent(poi, cfg));
        infoWindow.open(googleMap, marker);
      });
      return marker;
    });
  });
}

// ── Toggle layers ─────────────────────────────────────────────────────────────
function toggleLayer(key) {
  visibleLayers.value[key] = !visibleLayers.value[key];
  const show = visibleLayers.value[key];
  (markerSets[key] ?? []).forEach(m => m.setMap(show ? googleMap : null));
}

// ── Lifecycle ─────────────────────────────────────────────────────────────────
onMounted(async () => {
  try {
    const res = await axiosClient.get('/api/destinations');
    destinations.value = res.data;
  } catch {
    destinationsError.value = 'Failed to load destinations.';
  } finally {
    destinationsLoading.value = false;
  }

  // Init map after data is fetched (markers need the destinations array)
  await initMap();
});

onUnmounted(() => { googleMap = null; });
</script>

<template>
  <GuestLayout>

    <div class="relative h-52 md:h-64 flex items-end overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-slate-800 to-secondary">
        <div class="absolute inset-0 z-0">
                <img
                    src="@/assets/GALLERY_RBG-5.webp"
                    alt="Destinations"
                    class="w-full h-full object-cover scale-105"
                    style="animation: kenburns 20s ease-in-out infinite alternate;"
                />
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/40 to-transparent"></div>
            </div>
      </div>
      <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-10 w-full">
        <p class="text-primary text-sm font-semibold uppercase tracking-widest mb-2">Explore the Area</p>
        <h1 class="text-4xl md:text-5xl font-extrabold text-white drop-shadow-lg">Travel Map</h1>
        <p class="text-white/70 mt-2 text-base max-w-xl">
          All curated attractions + hospitals, transport hubs &amp; fuel stations within 25&nbsp;km of Hatharaliyadda.
        </p>
      </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

      <!-- Layer toggle buttons -->
      <div class="flex flex-wrap gap-2 mb-4">

        <button @click="toggleLayer('destinations')"
          :class="visibleLayers.destinations ? 'bg-green-700 text-white shadow-sm' : 'bg-slate-100 text-slate-500'"
          class="flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold border border-slate-200 transition-all hover:-translate-y-0.5">
          <span class="w-2.5 h-2.5 rounded-full bg-green-400 inline-block"></span>
          Attractions
          <span v-if="!destinationsLoading" class="text-xs font-normal opacity-70">({{ mappablePlaces.length }})</span>
        </button>

        <button @click="toggleLayer('hospital')"
          :class="visibleLayers.hospital ? 'bg-red-600 text-white shadow-sm' : 'bg-slate-100 text-slate-500'"
          class="flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold border border-slate-200 transition-all hover:-translate-y-0.5">
          <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
            <path d="M19 3H5a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2V5a2 2 0 00-2-2zm-7 14v-4H8v-2h4V7h2v4h4v2h-4v4h-2z"/>
          </svg>
          Hospitals
        </button>

        <button @click="toggleLayer('railway')"
          :class="visibleLayers.railway ? 'bg-blue-700 text-white shadow-sm' : 'bg-slate-100 text-slate-500'"
          class="flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold border border-slate-200 transition-all hover:-translate-y-0.5">
          <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 2c-4 0-8 .5-8 4v9.5A3.5 3.5 0 007.5 19L6 20.5v.5h12v-.5L16.5 19a3.5 3.5 0 003.5-3.5V6c0-3.5-4-4-8-4zm-3 13a1.5 1.5 0 110-3 1.5 1.5 0 010 3zm6 0a1.5 1.5 0 110-3 1.5 1.5 0 010 3zM6 9V6h5v3H6zm7 0V6h5v3h-5z"/>
          </svg>
          Railway Stations
        </button>

        <button @click="toggleLayer('bus')"
          :class="visibleLayers.bus ? 'bg-cyan-600 text-white shadow-sm' : 'bg-slate-100 text-slate-500'"
          class="flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold border border-slate-200 transition-all hover:-translate-y-0.5">
          <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
            <path d="M4 16c0 .88.39 1.67 1 2.22V20a1 1 0 001 1h1a1 1 0 001-1v-1h8v1a1 1 0 001 1h1a1 1 0 001-1v-1.78A2.99 2.99 0 0020 16V6c0-3.5-3.58-4-8-4S4 2.5 4 6v10zm3.5 1a1.5 1.5 0 110-3 1.5 1.5 0 010 3zm9 0a1.5 1.5 0 110-3 1.5 1.5 0 010 3zM6 6h12v5H6V6z"/>
          </svg>
          Bus Stands
        </button>

        <button @click="toggleLayer('fuel')"
          :class="visibleLayers.fuel ? 'bg-yellow-600 text-white shadow-sm' : 'bg-slate-100 text-slate-500'"
          class="flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold border border-slate-200 transition-all hover:-translate-y-0.5">
          <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
            <path d="M19.77 7.23l.01-.01-3.72-3.72L15 4.56l2.11 2.11c-.94.36-1.61 1.26-1.61 2.33a2.5 2.5 0 002.5 2.5c.36 0 .69-.08 1-.21v7.21a1 1 0 01-2 0V14a2 2 0 00-2-2h-1V5a2 2 0 00-2-2H6a2 2 0 00-2 2v16h10v-7.5h1.5v5a2.5 2.5 0 005 0V9c0-.69-.28-1.32-.73-1.77zM18 10a1 1 0 110-2 1 1 0 010 2zM6 9V5.5h6V9H6z"/>
          </svg>
          Fuel Stations
        </button>
      </div>

      <!-- Map container -->
      <div class="relative">
        <!-- Loading overlay -->
        <div v-if="destinationsLoading"
          class="absolute inset-0 z-10 bg-slate-100 rounded-2xl flex items-center justify-center"
          style="height:600px">
          <div class="flex flex-col items-center gap-3">
            <svg class="w-8 h-8 text-[#00ed64] animate-spin" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
            </svg>
            <p class="text-sm text-slate-500 font-medium">Loading map data…</p>
          </div>
        </div>

        <!-- Error banner -->
        <div v-if="destinationsError"
          class="mb-3 bg-amber-50 border border-amber-200 text-amber-800 rounded-xl px-4 py-3 text-sm flex items-center gap-2">
          <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
          </svg>
          {{ destinationsError }} — showing map without destination markers.
        </div>

        <div id="google-map" class="w-full rounded-2xl overflow-hidden shadow-2xl border border-slate-200" style="height:600px"></div>

        <!-- Places-without-coords notice -->
        <div
          v-if="!destinationsLoading && destinations.length > mappablePlaces.length"
          class="mt-2 text-xs text-slate-400 flex items-center gap-1.5"
        >
          <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
          {{ destinations.length - mappablePlaces.length }} place(s) are not shown on the map because they have no coordinates set. Add lat/lng via the admin panel.
        </div>
      </div>

      <!-- Attraction Index -->
      <div class="mt-8">
        <div class="flex items-center justify-between mb-4">
          <h2 class="text-lg font-bold text-secondary">Attraction Index</h2>
          <span v-if="!destinationsLoading" class="text-xs text-slate-400 font-medium">{{ destinations.length }} places</span>
        </div>

        <!-- Skeleton -->
        <div v-if="destinationsLoading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3">
          <div v-for="i in 8" :key="i" class="h-16 bg-slate-100 rounded-xl animate-pulse"></div>
        </div>

        <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3">
          <a
            v-for="(d, i) in destinations"
            :key="d.slug"
            :href="`/destinations/${d.slug}`"
            class="flex items-center gap-3 p-3 rounded-xl bg-white border border-slate-100 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all group"
          >
            <span
              class="flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold"
              :style="`background:${catColor[d.category?.category_name] ?? '#16a34a'}`"
            >{{ i + 1 }}</span>
            <div class="min-w-0">
              <p class="text-sm font-semibold text-slate-800 group-hover:text-primary transition-colors leading-snug truncate">{{ d.name }}</p>
              <p class="text-xs text-slate-400">
                {{ d.category?.category_name ?? '—' }} · {{ d.distance_km }} km
                <span v-if="!d.lat" class="ml-1 text-amber-400" title="No map coordinates">⚠</span>
              </p>
            </div>
          </a>
        </div>
      </div>

      <!-- POI Reference Tables -->
      <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
        <div v-for="type in ['hospital','railway','bus','fuel']" :key="type"
          class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
          <div class="px-5 py-4 border-b border-slate-100 flex items-center gap-2"
            :style="`background:${poiConfig[type].color}18`">

            <span class="flex items-center justify-center w-6 h-6 rounded-full flex-shrink-0"
              :style="`background:${poiConfig[type].color}`">

              <svg v-if="type === 'hospital'" class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 24 24">
                <path d="M19 3H5a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2V5a2 2 0 00-2-2zm-7 14v-4H8v-2h4V7h2v4h4v2h-4v4h-2z"/>
              </svg>

              <svg v-else-if="type === 'railway'" class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2c-4 0-8 .5-8 4v9.5A3.5 3.5 0 007.5 19L6 20.5v.5h12v-.5L16.5 19a3.5 3.5 0 003.5-3.5V6c0-3.5-4-4-8-4zm-3 13a1.5 1.5 0 110-3 1.5 1.5 0 010 3zm6 0a1.5 1.5 0 110-3 1.5 1.5 0 010 3zM6 9V6h5v3H6zm7 0V6h5v3h-5z"/>
              </svg>

              <svg v-else-if="type === 'bus'" class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 24 24">
                <path d="M4 16c0 .88.39 1.67 1 2.22V20a1 1 0 001 1h1a1 1 0 001-1v-1h8v1a1 1 0 001 1h1a1 1 0 001-1v-1.78A2.99 2.99 0 0020 16V6c0-3.5-3.58-4-8-4S4 2.5 4 6v10zm3.5 1a1.5 1.5 0 110-3 1.5 1.5 0 010 3zm9 0a1.5 1.5 0 110-3 1.5 1.5 0 010 3zM6 6h12v5H6V6z"/>
              </svg>

              <svg v-else-if="type === 'fuel'" class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 24 24">
                <path d="M19.77 7.23l.01-.01-3.72-3.72L15 4.56l2.11 2.11c-.94.36-1.61 1.26-1.61 2.33a2.5 2.5 0 002.5 2.5c.36 0 .69-.08 1-.21v7.21a1 1 0 01-2 0V14a2 2 0 00-2-2h-1V5a2 2 0 00-2-2H6a2 2 0 00-2 2v16h10v-7.5h1.5v5a2.5 2.5 0 005 0V9c0-.69-.28-1.32-.73-1.77zM18 10a1 1 0 110-2 1 1 0 010 2zM6 9V5.5h6V9H6z"/>
              </svg>
            </span>

            <h3 class="font-bold text-slate-800 text-sm">{{ poiConfig[type].label }}</h3>
          </div>
          <ul class="divide-y divide-slate-50">
            <li v-for="poi in pois.filter(p => p.type === type)" :key="poi.name" class="px-5 py-3">
              <p class="text-sm font-semibold text-slate-700">{{ poi.name }}</p>
              <p class="text-xs text-slate-400 mt-0.5">{{ poi.info }}</p>
            </li>
          </ul>
        </div>
      </div>

    </div>
  </GuestLayout>
</template>

<style scoped>
@keyframes kenburns {
    0%   { transform: scale(1); }
    100% { transform: scale(1.08); }
}
</style>