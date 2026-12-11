@extends('layouts.app')

@section('title', __('messages.nearby_title') . ' - CyberHeritage')

@section('content')
<style>
    .nearby-page {
        background: #f8f9fc;
        padding: 20px 0 40px;
        min-height: 80vh;
    }
    .nearby-header { text-align: center; margin-bottom: 25px; }
    .nearby-header h2 { font-size: 28px; font-weight: 700; color: #2d2d2d; margin-bottom: 4px; }
    .nearby-header p { color: #999; font-size: 15px; margin: 0; }

    .map-wrapper {
        background: #ffffff;
        border-radius: 20px;
        padding: 15px;
        box-shadow: 0 2px 16px rgba(0,0,0,0.04);
        border: 1px solid #eee;
    }
    #map { height: 400px; width: 100%; border-radius: 14px; border: 1px solid #eee; z-index: 1; }

    .btn-locate {
        background: #c0392b;
        color: #fff !important;
        border: none;
        padding: 10px 28px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s ease;
        cursor: pointer;
        box-shadow: 0 4px 15px rgba(192,57,43,0.15);
    }
    .btn-locate:hover { background: #e74c3c; transform: scale(1.02); color: #fff !important; }
    .btn-locate:disabled { opacity: 0.6; cursor: not-allowed; }

    .places-sidebar {
        background: #ffffff;
        border-radius: 20px;
        padding: 18px 16px;
        box-shadow: 0 2px 16px rgba(0,0,0,0.04);
        border: 1px solid #eee;
        max-height: 440px;
        overflow-y: auto;
    }
    .places-sidebar::-webkit-scrollbar { width: 4px; }
    .places-sidebar::-webkit-scrollbar-thumb { background: #ddd; border-radius: 10px; }
    .places-sidebar .title { font-weight: 700; color: #2d2d2d; margin-bottom: 12px; font-size: 15px; }
    .places-sidebar .title span { color: #aaa; font-weight: 400; font-size: 13px; }

    .filter-btns {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        margin-bottom: 12px;
    }
    .filter-btns .btn-filter {
        padding: 5px 14px;
        border-radius: 50px;
        border: 1px solid #eee;
        background: #fff;
        font-size: 12px;
        font-weight: 600;
        color: #888;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .filter-btns .btn-filter:hover { border-color: #c0392b; color: #c0392b; }
    .filter-btns .btn-filter.active { background: #c0392b; color: #fff; border-color: #c0392b; }

    .radius-select {
        border-radius: 50px !important;
        padding: 8px 16px !important;
        border: 1px solid #eee !important;
        font-size: 13px !important;
        color: #555 !important;
        background: #fff !important;
        width: 100% !important;
        margin-bottom: 12px !important;
    }

    .place-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        border-radius: 12px;
        transition: all 0.3s ease;
        cursor: pointer;
        margin-bottom: 4px;
        border: 1px solid transparent;
    }
    .place-item:hover { background: #f5f5f5; border-color: #eee; }
    .place-item .icon {
        font-size: 18px;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f5f5f5;
        border-radius: 10px;
        flex-shrink: 0;
    }
    .place-item .info { flex: 1; }
    .place-item .info .name { font-weight: 600; font-size: 14px; color: #2d2d2d; }
    .place-item .info .type { font-size: 12px; color: #aaa; }
    .place-item .distance { font-size: 13px; font-weight: 600; color: #c0392b; }

    .empty-state { text-align: center; padding: 30px 0; color: #aaa; }
    .empty-state .icon { font-size: 40px; opacity: 0.3; margin-bottom: 8px; }

    .loading-spinner {
        display: inline-block; width: 20px; height: 20px;
        border: 3px solid #eee; border-top: 3px solid #c0392b;
        border-radius: 50%; animation: spin 0.8s linear infinite;
    }
    @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

    .user-marker { background: #c0392b; color: #fff; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; font-size: 18px; border: 3px solid #fff; box-shadow: 0 4px 15px rgba(192,57,43,0.4); }
    .place-marker { background: #f39c12; color: #fff; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; font-size: 13px; border: 2px solid #fff; box-shadow: 0 4px 15px rgba(0,0,0,0.15); }

    /* ===== ✅ مؤشر التحميل ===== */
    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255,255,255,0.7);
        backdrop-filter: blur(4px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    }
    .loading-overlay.active { display: flex; }
    .loading-overlay .content {
        text-align: center;
        background: #fff;
        padding: 30px 40px;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.1);
    }
    .loading-overlay .content .spinner {
        width: 50px;
        height: 50px;
        border: 4px solid #eee;
        border-top: 4px solid #c0392b;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
        margin: 0 auto 15px;
    }
    .loading-overlay .content p {
        color: #888;
        font-size: 15px;
        margin: 0;
    }

    @media (max-width: 768px) {
        .nearby-header h2 { font-size: 22px; }
        #map { height: 280px; }
        .places-sidebar { max-height: 300px; }
        .place-item { padding: 8px 10px; }
        .btn-locate { padding: 8px 18px; font-size: 13px; }
    }
</style>

{{-- ===== ✅ مؤشر التحميل ===== --}}
<div class="loading-overlay" id="loadingOverlay">
    <div class="content">
        <div class="spinner"></div>
        <p>⏳ {{ __('messages.nearby_loading') }}</p>
    </div>
</div>

<div class="nearby-page">
    <div class="container">

        <div class="nearby-header">
            <h2>📍 {{ __('messages.nearby_title') }}</h2>
            <p>{{ __('messages.nearby_subtitle') }}</p>
        </div>

        <div class="row g-3">
            <!-- ===== الخريطة ===== -->
            <div class="col-lg-8">
                <div class="map-wrapper">
                    <div id="map"></div>
                    <div class="text-center mt-3">
                        <button onclick="locateUser()" class="btn-locate" id="locateBtn">
                            <i class="fas fa-location-dot me-2"></i> {{ __('messages.nearby_locate_btn') }}
                        </button>
                        <span id="loadingMsg" style="display: none; margin-left: 10px; color: #999; font-size: 13px;">
                            <span class="loading-spinner"></span> {{ __('messages.nearby_searching') }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- ===== القائمة الجانبية ===== -->
            <div class="col-lg-4">
                <div class="places-sidebar" id="placesContainer">

                    <div class="title">
                        📋 {{ __('messages.nearby_places_list') }} <span id="placesCount" style="color:#aaa;font-weight:400;font-size:13px;"></span>
                    </div>

                    <!-- ===== نطاق البحث ===== -->
                    <select class="radius-select" id="radiusSelect" onchange="changeRadius()">
                        <option value="3000">📍 {{ __('messages.nearby_radius_1km') }}</option>
                        <option value="5000">📍 {{ __('messages.nearby_radius_3km') }}</option>
                        <option value="10000" selected>📍 {{ __('messages.nearby_radius_5km') }}</option>
                        <option value="20000">📍 {{ __('messages.nearby_radius_10km') }}</option>
                        <option value="50000">📍 {{ __('messages.nearby_radius_25km') }}</option>
                    </select>

                    <!-- ===== فلتر ===== -->
                    <div class="filter-btns" id="filterBtns">
                        <button class="btn-filter active" data-filter="all" onclick="filterPlaces('all')">🌍 {{ __('messages.nearby_filter_all') }}</button>
                        <button class="btn-filter" data-filter="متحف" onclick="filterPlaces('متحف')">🏛️ {{ __('messages.nearby_filter_historical') }}</button>
                        <button class="btn-filter" data-filter="مطعم" onclick="filterPlaces('مطعم')">🍽️ {{ __('messages.nearby_filter_restaurants') }}</button>
                        <button class="btn-filter" data-filter="فندق" onclick="filterPlaces('فندق')">🏨 {{ __('messages.nearby_filter_hotels') }}</button>
                        <button class="btn-filter" data-filter="مستشفى" onclick="filterPlaces('مستشفى')">🏥 {{ __('messages.nearby_filter_hospitals') }}</button>
                        <button class="btn-filter" data-filter="بنك" onclick="filterPlaces('بنك')">🏦 {{ __('messages.nearby_filter_banks') }}</button>
                    </div>

                    <div id="placesList">
                        <div class="empty-state">
                            <div class="icon">📍</div>
                            <p>{{ __('messages.nearby_empty_initial') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
let map;
let markersLayer = L.layerGroup();
let userLocation = null;
let isLocating = false;
let allPlaces = [];
let currentFilter = 'all';
let currentRadius = 10000;
let isFirstLoad = true;

// ===== ✅ تغيير نطاق البحث =====
function changeRadius() {
    currentRadius = parseInt(document.getElementById('radiusSelect').value);
    if (userLocation) {
        fetchNearbyPlaces(userLocation.lat, userLocation.lng);
    }
}

// ===== ✅ فلتر =====
function filterPlaces(filter) {
    currentFilter = filter;

    document.querySelectorAll('.btn-filter').forEach(btn => {
        btn.classList.remove('active');
        if (btn.dataset.filter === filter) btn.classList.add('active');
    });

    let filtered = allPlaces;
    if (filter !== 'all') {
        filtered = allPlaces.filter(p => p.type === filter);
    }

    displayPlacesList(filtered);
    displayPlacesOnMap(filtered);
}

// ===== ✅ تحديد موقع المستخدم =====
function locateUser() {
    if (isLocating) return;
    isLocating = true;

    const btn = document.getElementById('locateBtn');
    const loading = document.getElementById('loadingMsg');
    const overlay = document.getElementById('loadingOverlay');

    btn.disabled = true;
    btn.innerHTML = '<span class="loading-spinner" style="width:18px;height:18px;"></span> {{ __('messages.nearby_locating') }}';
    loading.style.display = 'inline-block';
    overlay.classList.add('active');

    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-location-dot me-2"></i> {{ __('messages.nearby_locate_btn') }}';
                loading.style.display = 'none';
                overlay.classList.remove('active');
                isLocating = false;
                isFirstLoad = false;
                initMap(lat, lng);
            },
            function(error) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-location-dot me-2"></i> {{ __('messages.nearby_locate_btn') }}';
                loading.style.display = 'none';
                overlay.classList.remove('active');
                isLocating = false;
                alert('⚠️ {{ __('messages.nearby_location_error') }}');
                initMap(30.0444, 31.2357);
            },
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0
            }
        );
    } else {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-location-dot me-2"></i> {{ __('messages.nearby_locate_btn') }}';
        loading.style.display = 'none';
        overlay.classList.remove('active');
        isLocating = false;
        alert('{{ __('messages.nearby_location_not_supported') }}');
        initMap(30.0444, 31.2357);
    }
}

// ===== ✅ تهيئة الخريطة =====
function initMap(lat, lng) {
    if (map) { map.remove(); }

    map = L.map('map').setView([lat, lng], 15);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);

    const userIcon = L.divIcon({
        html: '<div class="user-marker"><i class="fas fa-user"></i></div>',
        className: '',
        iconSize: [40, 40],
        iconAnchor: [20, 40],
    });

    L.marker([lat, lng], { icon: userIcon }).addTo(map)
        .bindPopup('📍 {{ __('messages.nearby_you_are_here') }}')
        .openPopup();

    userLocation = { lat, lng };
    fetchNearbyPlaces(lat, lng);
}

// ===== ✅ جلب الأماكن القريبة =====
function fetchNearbyPlaces(lat, lng) {
    const list = document.getElementById('placesList');
    const count = document.getElementById('placesCount');
    const loading = document.getElementById('loadingMsg');
    const overlay = document.getElementById('loadingOverlay');

    loading.style.display = 'inline-block';
    overlay.classList.add('active');
    list.innerHTML = '<div class="text-center text-muted py-4"><span class="loading-spinner"></span> {{ __('messages.nearby_searching') }}</div>';

    fetch('{{ route("nearby.find") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            latitude: lat,
            longitude: lng,
            radius: currentRadius
        })
    })
    .then(response => response.json())
    .then(data => {
        loading.style.display = 'none';
        overlay.classList.remove('active');

        if (data.success && data.places && data.places.length > 0) {
            allPlaces = data.places;
            count.textContent = `(${allPlaces.length})`;

            let filtered = allPlaces;
            if (currentFilter !== 'all') {
                filtered = allPlaces.filter(p => p.type === currentFilter);
            }

            displayPlacesOnMap(filtered);
            displayPlacesList(filtered);
        } else {
            allPlaces = [];
            list.innerHTML = `<div class="empty-state"><div class="icon">🔍</div><p>{{ __('messages.nearby_empty_no_places') }}</p></div>`;
            count.textContent = '(0)';
        }
    })
    .catch(() => {
        loading.style.display = 'none';
        overlay.classList.remove('active');
        list.innerHTML = `<div class="empty-state"><div class="icon">⚠️</div><p>{{ __('messages.nearby_empty_error') }}</p></div>`;
        count.textContent = '(0)';
    });
}

// ===== عرض الأماكن على الخريطة =====
function displayPlacesOnMap(places) {
    const icon = L.divIcon({
        html: '<div class="place-marker"><i class="fas fa-location-dot"></i></div>',
        className: '',
        iconSize: [32, 32],
        iconAnchor: [16, 32],
    });

    markersLayer.clearLayers();

    places.forEach(place => {
        const marker = L.marker([place.lat, place.lng], { icon }).addTo(map);
        marker.bindPopup(`<strong>${place.name}</strong><br>📍 ${place.type}<br>📏 ${place.distance_text}`);
        markersLayer.addLayer(marker);

        L.circle([place.lat, place.lng], {
            radius: 60,
            color: '#f39c12',
            fillColor: '#f39c12',
            fillOpacity: 0.04,
            weight: 1,
        }).addTo(map);
    });

    if (places.length > 0) {
        const bounds = L.latLngBounds(places.map(p => [p.lat, p.lng]));
        if (userLocation) bounds.extend([userLocation.lat, userLocation.lng]);
        map.fitBounds(bounds, { padding: [50, 50] });
    }
}

// ===== عرض القائمة الجانبية =====
function displayPlacesList(places) {
    const list = document.getElementById('placesList');

    if (places.length === 0) {
        list.innerHTML = `<div class="empty-state"><div class="icon">🔍</div><p>{{ __('messages.nearby_empty_filter') }}</p></div>`;
        return;
    }

    const icons = {
        'متحف': '🏛️',
        'مطعم': '🍽️',
        'فندق': '🏨',
        'مستشفى': '🏥',
        'بنك': '🏦',
        'صيدلية': '💊',
        'محطة وقود': '⛽',
        'معلم سياحي': '📍',
        'مقهى': '☕',
        'وجبات سريعة': '🍔',
        'خدمة': '🔧',
    };

    list.innerHTML = places.map(place => {
        const icon = icons[place.type] || '📍';
        return `
            <div class="place-item" onclick="flyTo(${place.lat}, ${place.lng})">
                <div class="icon">${icon}</div>
                <div class="info">
                    <div class="name">${place.name}</div>
                    <div class="type">${place.type}</div>
                </div>
                <div class="distance">${place.distance_text}</div>
            </div>
        `;
    }).join('');
}

// ===== التحرك إلى موقع =====
function flyTo(lat, lng) {
    if (map) { map.flyTo([lat, lng], 16); }
}

// ===== ✅ تحميل الصفحة - من غير بحث تلقائي =====
document.addEventListener('DOMContentLoaded', function() {
    // ===== نعرض الخريطة بس من غير بحث =====
    const defaultLat = 30.0444;
    const defaultLng = 31.2357;

    if (map) { map.remove(); }

    map = L.map('map').setView([defaultLat, defaultLng], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);

    const userIcon = L.divIcon({
        html: '<div class="user-marker"><i class="fas fa-user"></i></div>',
        className: '',
        iconSize: [40, 40],
        iconAnchor: [20, 40],
    });

    L.marker([defaultLat, defaultLng], { icon: userIcon }).addTo(map)
        .bindPopup('📍 {{ __('messages.nearby_map_initial_prompt') }}')
        .openPopup();

    // ===== ✅ محاولة تحديد الموقع بشكل غير متزامن (من غير ما يوقف الصفحة) =====
    setTimeout(function() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    // ===== تم تحديد الموقع، نحدث الخريطة =====
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    userLocation = { lat, lng };
                    map.setView([lat, lng], 15);

                    // ===== تحديث مكان المستخدم =====
                    L.marker([lat, lng], { icon: userIcon }).addTo(map)
                        .bindPopup('📍 {{ __('messages.nearby_you_are_here') }}')
                        .openPopup();
                },
                function() {
                    // ===== فشل تحديد الموقع، نستخدم الموقع الافتراضي =====
                    console.log('{{ __('messages.nearby_location_auto_fail') }}');
                },
                {
                    enableHighAccuracy: true,
                    timeout: 5000,
                    maximumAge: 0
                }
            );
        }
    }, 1000); // ✅ تأخير 1 ثانية عشان الصفحة تتحمل أولاً
});
</script>
@endsection