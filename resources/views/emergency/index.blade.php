@extends('layouts.app')

@section('title', __('messages.emergency_title') . ' - CyberHeritage')

@section('content')
<style>
    .emergency-page {
        background: linear-gradient(135deg, #f5f7fa 0%, #e8edf5 100%);
        padding: 30px 0;
        min-height: 80vh;
    }
    .emergency-header { text-align: center; margin-bottom: 30px; }
    .emergency-header h2 { font-size: 32px; font-weight: 700; color: #2d2d2d; }
    .emergency-header p { color: #aaa; font-size: 16px; margin: 0; }

    .emergency-card {
        background: #fff; border-radius: 20px; padding: 25px 15px;
        text-align: center; box-shadow: 0 4px 20px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04); transition: all 0.3s ease; height: 100%;
    }
    .emergency-card:hover { transform: translateY(-5px); box-shadow: 0 12px 40px rgba(0,0,0,0.08); }
    .emergency-card .icon { font-size: 48px; margin-bottom: 5px; }
    .emergency-card .number { font-size: 32px; font-weight: 900; color: #c0392b; }
    .emergency-card .label { font-size: 14px; color: #888; margin: 5px 0 10px; }

    .btn-call {
        display: inline-block; background: linear-gradient(135deg, #c0392b, #e74c3c);
        color: #fff !important; border: none; padding: 10px 20px;
        border-radius: 50px; font-weight: 600; font-size: 14px;
        transition: all 0.3s ease; text-decoration: none; cursor: pointer;
        width: 100%; text-align: center; box-shadow: 0 4px 15px rgba(192,57,43,0.2);
    }
    .btn-call:hover { transform: scale(1.03); box-shadow: 0 8px 30px rgba(192,57,43,0.3); color: #fff !important; }

    .btn-service {
        display: inline-block; background: linear-gradient(135deg, #2980b9, #3498db);
        color: #fff !important; border: none; padding: 12px 24px;
        border-radius: 50px; font-weight: 600; font-size: 14px;
        transition: all 0.3s ease; text-decoration: none; cursor: pointer;
        width: 100%; text-align: center; box-shadow: 0 4px 15px rgba(41,128,185,0.2);
    }
    .btn-service:hover { transform: scale(1.03); box-shadow: 0 8px 30px rgba(41,128,185,0.3); color: #fff !important; }

    .service-card {
        background: #fff; border-radius: 20px; padding: 25px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.04); border: 1px solid rgba(0,0,0,0.04);
        transition: all 0.3s ease; height: 100%;
    }
    .service-card:hover { transform: translateY(-3px); box-shadow: 0 10px 30px rgba(0,0,0,0.06); }
    .service-card h5 { font-weight: 700; color: #2d2d2d; margin-bottom: 10px; }
    .service-card p { color: #888; font-size: 14px; margin-bottom: 12px; }

    #map { height: 420px; width: 100%; border-radius: 16px; border: 2px solid rgba(0,0,0,0.04); z-index: 1; }

    .result-item { padding: 10px 14px; border-bottom: 1px solid #f5f5f5; cursor: pointer; transition: all 0.3s ease; }
    .result-item:hover { background: rgba(192,57,43,0.03); }
    .result-item .name { font-weight: 600; color: #2d2d2d; }
    .result-item .address { font-size: 13px; color: #aaa; }

    .loading-spinner {
        display: inline-block; width: 24px; height: 24px;
        border: 3px solid #eee; border-top: 3px solid #c0392b;
        border-radius: 50%; animation: spin 0.8s linear infinite;
    }
    @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

    .user-marker { background: #c0392b; color: #fff; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; font-size: 18px; border: 3px solid #fff; box-shadow: 0 4px 15px rgba(192,57,43,0.4); }
    .place-marker { background: #f39c12; color: #fff; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; font-size: 14px; border: 2px solid #fff; box-shadow: 0 4px 15px rgba(0,0,0,0.15); }

    .input-search { border-radius: 50px !important; padding: 12px 20px !important; border: 2px solid #eee !important; transition: all 0.3s ease !important; }
    .input-search:focus { border-color: #c0392b !important; box-shadow: 0 0 0 4px rgba(192,57,43,0.04) !important; outline: none !important; }

    .btn-locate {
        display: inline-block; background: linear-gradient(135deg, #27ae60, #2ecc71);
        color: #fff !important; border: none; padding: 12px 24px;
        border-radius: 50px; font-weight: 600; font-size: 14px;
        transition: all 0.3s ease; text-decoration: none; cursor: pointer;
        width: 100%; text-align: center; box-shadow: 0 4px 15px rgba(39,174,96,0.2);
    }
    .btn-locate:hover { transform: scale(1.03); box-shadow: 0 8px 30px rgba(39,174,96,0.3); color: #fff !important; }

    .location-status {
        font-size: 13px;
        color: #888;
        margin-top: 8px;
        padding: 8px 12px;
        border-radius: 10px;
        background: #f8f6f4;
    }
    .location-status.success { color: #27ae60; background: rgba(39,174,96,0.05); }
    .location-status.error { color: #e74c3c; background: rgba(231,76,60,0.05); }
    .location-status.loading { color: #f39c12; background: rgba(243,156,18,0.05); }

    @media (max-width: 768px) {
        .emergency-card .number { font-size: 24px; }
        .btn-call, .btn-service { font-size: 13px; padding: 10px 16px; }
        #map { height: 300px; }
        .emergency-header h2 { font-size: 26px; }
    }
</style>

<div class="emergency-page">
    <div class="container">

        <div class="emergency-header">
            <h2>🚨 {{ __('messages.emergency_title') }}</h2>
            <p>{{ __('messages.emergency_subtitle') }}</p>
        </div>

        <div class="row g-4">
            <div class="col-md-3 col-6">
                <div class="emergency-card" style="border-top: 4px solid #e74c3c;">
                    <div class="icon">🚑</div>
                    <div class="number">123</div>
                    <div class="label">{{ __('messages.emergency_ambulance') }}</div>
                    <a href="tel:123" class="btn-call"><i class="fas fa-phone me-2"></i> {{ __('messages.emergency_call_now') }}</a>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="emergency-card" style="border-top: 4px solid #3498db;">
                    <div class="icon">👮</div>
                    <div class="number">122</div>
                    <div class="label">{{ __('messages.emergency_police') }}</div>
                    <a href="tel:122" class="btn-call"><i class="fas fa-phone me-2"></i> {{ __('messages.emergency_call_now') }}</a>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="emergency-card" style="border-top: 4px solid #f39c12;">
                    <div class="icon">🏛️</div>
                    <div class="number">126</div>
                    <div class="label">{{ __('messages.emergency_tourism_police') }}</div>
                    <a href="tel:126" class="btn-call"><i class="fas fa-phone me-2"></i> {{ __('messages.emergency_call_now') }}</a>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="emergency-card" style="border-top: 4px solid #e67e22;">
                    <div class="icon">🚒</div>
                    <div class="number">180</div>
                    <div class="label">{{ __('messages.emergency_civil_defense') }}</div>
                    <a href="tel:180" class="btn-call"><i class="fas fa-phone me-2"></i> {{ __('messages.emergency_call_now') }}</a>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-3">
            <div class="col-md-6">
                <div class="service-card">
                    <h5><i class="fas fa-flag me-2" style="color: #c0392b;"></i> {{ __('messages.emergency_search_embassy') }}</h5>
                    <p>{{ __('messages.emergency_search_embassy_desc') }}</p>
                    <div class="d-flex gap-2">
                        <input type="text" id="country-input" class="form-control input-search" placeholder="{{ __('messages.emergency_search_embassy_placeholder') }}">
                        <button onclick="searchEmbassy()" class="btn-service" style="width: auto; padding: 10px 24px;">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                    <div id="embassy-results" class="mt-3" style="display: none;">
                        <div id="embassy-list"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="service-card">
                    <h5><i class="fas fa-hospital me-2" style="color: #c0392b;"></i> {{ __('messages.emergency_nearest_hospital') }}</h5>
                    <p>{{ __('messages.emergency_nearest_hospital_desc') }}</p>
                    <button onclick="findNearestHospital()" class="btn-service">
                        <i class="fas fa-location-dot me-2"></i> {{ __('messages.emergency_find_hospital_btn') }}
                    </button>
                    <div id="hospital-results" class="mt-3" style="display: none;">
                        <div id="hospital-list"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ✅ تحديد موقع يدوي --}}
        <div class="row mt-3">
            <div class="col-12">
                <div class="service-card" style="background: #f8f6f4;">
                    <h5><i class="fas fa-map-pin me-2" style="color: #c0392b;"></i> {{ __('messages.emergency_manual_location') }}</h5>
                    <p style="font-size: 13px; color: #888;">{{ __('messages.emergency_manual_location_desc') }}</p>
                    <div class="row g-2">
                        <div class="col-md-5">
                            <input type="text" id="manual-lat" class="form-control input-search" placeholder="{{ __('messages.emergency_latitude') }}">
                        </div>
                        <div class="col-md-5">
                            <input type="text" id="manual-lng" class="form-control input-search" placeholder="{{ __('messages.emergency_longitude') }}">
                        </div>
                        <div class="col-md-2">
                            <button onclick="setManualLocation()" class="btn btn-service" style="width: 100%; padding: 10px;">
                                <i class="fas fa-check"></i>
                            </button>
                        </div>
                    </div>
                    <div style="font-size: 12px; color: #aaa; margin-top: 6px;">
                        💡 {{ __('messages.emergency_coordinates_hint') }} <a href="https://www.google.com/maps" target="_blank" style="color: #c0392b;">{{ __('messages.emergency_google_maps') }}</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="service-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 style="margin: 0;"><i class="fas fa-map me-2" style="color: #c0392b;"></i> {{ __('messages.emergency_map') }}</h5>
                        <div class="d-flex gap-2">
                            <button onclick="useDefaultLocation()" class="btn btn-locate" style="width: auto; padding: 8px 20px; background: #95a5a6;">
                                <i class="fas fa-map-pin me-2"></i> {{ __('messages.emergency_cairo') }}
                            </button>
                            <button onclick="locateMe()" class="btn btn-locate" style="width: auto; padding: 8px 20px;">
                                <i class="fas fa-location-dot me-2"></i> {{ __('messages.emergency_locate_me') }}
                            </button>
                        </div>
                    </div>
                    <div id="map"></div>
                    <div id="location-status" class="location-status mt-2">📍 {{ __('messages.emergency_locate_prompt') }}</div>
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
let mapInitialized = false;

// ===== ✅ تحديد موقع يدوي =====
function setManualLocation() {
    const lat = parseFloat(document.getElementById('manual-lat').value);
    const lng = parseFloat(document.getElementById('manual-lng').value);

    if (isNaN(lat) || isNaN(lng) || lat < -90 || lat > 90 || lng < -180 || lng > 180) {
        alert('⚠️ {{ __('messages.emergency_coordinates_error') }}');
        return;
    }

    const status = document.getElementById('location-status');
    status.className = 'location-status success';
    status.innerHTML = `✅ {{ __('messages.emergency_manual_set') }}: ${lat.toFixed(6)}, ${lng.toFixed(6)}`;

    userLocation = [lat, lng];
    initMap(lat, lng);
}

// ===== ✅ استخدام موقع القاهرة الافتراضي =====
function useDefaultLocation() {
    const status = document.getElementById('location-status');
    status.className = 'location-status success';
    status.innerHTML = '📍 {{ __('messages.emergency_default_cairo') }}';
    userLocation = [30.0444, 31.2357];
    initMap(30.0444, 31.2357);
}

// ===== ✅ دالة تحديد الموقع المتطورة =====
function locateMe() {
    const status = document.getElementById('location-status');
    status.className = 'location-status loading';
    status.innerHTML = '⏳ {{ __('messages.emergency_locating') }}';

    if (!navigator.geolocation) {
        status.className = 'location-status error';
        status.innerHTML = '❌ {{ __('messages.emergency_geolocation_not_supported') }}';
        initMap(30.0444, 31.2357);
        return;
    }

    const options = {
        enableHighAccuracy: true,
        timeout: 30000,
        maximumAge: 0,
    };

    navigator.geolocation.getCurrentPosition(
        function(position) {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            const accuracy = position.coords.accuracy;

            let accuracyText = '';
            if (accuracy < 50) {
                accuracyText = '🟢 {{ __('messages.emergency_accuracy_high') }}';
            } else if (accuracy < 200) {
                accuracyText = '🟡 {{ __('messages.emergency_accuracy_good') }}';
            } else {
                accuracyText = '🟠 {{ __('messages.emergency_accuracy_low') }} ' + Math.round(accuracy) + 'm';
            }

            status.className = 'location-status success';
            status.innerHTML = `
                ✅ {{ __('messages.emergency_location_found') }}: ${lat.toFixed(6)}, ${lng.toFixed(6)}
                <br>
                <span style="font-size: 12px; color: #888;">${accuracyText}</span>
            `;

            fetch('{{ route("emergency.save-location") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    latitude: lat,
                    longitude: lng,
                    accuracy: accuracy
                })
            });

            userLocation = [lat, lng];
            initMap(lat, lng);

        },
        function(error) {
            let msg = '';
            switch(error.code) {
                case error.PERMISSION_DENIED:
                    msg = '❌ {{ __('messages.emergency_permission_denied') }}';
                    break;
                case error.POSITION_UNAVAILABLE:
                    msg = '❌ {{ __('messages.emergency_position_unavailable') }}';
                    break;
                case error.TIMEOUT:
                    msg = '❌ {{ __('messages.emergency_timeout') }}';
                    break;
                default:
                    msg = '❌ {{ __('messages.emergency_location_failed') }}: ' + error.message;
            }
            status.className = 'location-status error';
            status.innerHTML = msg + '<br><span style="font-size: 12px; color: #888;">📍 {{ __('messages.emergency_default_fallback') }}</span>';
            initMap(30.0444, 31.2357);
        },
        options
    );
}

// ===== ✅ تهيئة الخريطة =====
function initMap(lat, lng) {
    if (map) { map.remove(); }

    // ===== التحقق من موقع محفوظ =====
    @if(session('user_latitude') && session('user_longitude'))
        const savedLat = {{ session('user_latitude') }};
        const savedLng = {{ session('user_longitude') }};
        if (!isNaN(savedLat) && !isNaN(savedLng) && savedLat !== 0 && savedLng !== 0) {
            lat = savedLat;
            lng = savedLng;
            const status = document.getElementById('location-status');
            status.className = 'location-status success';
            status.innerHTML = `📍 {{ __('messages.emergency_saved_location') }}: ${lat.toFixed(6)}, ${lng.toFixed(6)}`;
        }
    @endif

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
        .bindPopup('📍 {{ __('messages.emergency_you_are_here') }}')
        .openPopup();

    userLocation = [lat, lng];
    mapInitialized = true;
    fetchNearbyPlaces(lat, lng);
}

// ===== ✅ جلب الأماكن القريبة =====
function fetchNearbyPlaces(lat, lng) {
    const places = [
        { name: '🏥 {{ __('messages.emergency_hospital') }}', lat: lat + 0.005, lng: lng + 0.005, type: '{{ __('messages.emergency_hospital') }}' },
        { name: '👮 {{ __('messages.emergency_police_station') }}', lat: lat - 0.003, lng: lng + 0.008, type: '{{ __('messages.emergency_police') }}' },
        { name: '🏛️ {{ __('messages.emergency_tourism_police') }}', lat: lat + 0.008, lng: lng - 0.004, type: '{{ __('messages.emergency_tourism_police') }}' },
    ];

    const icon = L.divIcon({
        html: '<div class="place-marker"><i class="fas fa-location-dot"></i></div>',
        className: '',
        iconSize: [32, 32],
        iconAnchor: [16, 32],
    });

    markersLayer.clearLayers();

    places.forEach(place => {
        const marker = L.marker([place.lat, place.lng], { icon }).addTo(map);
        marker.bindPopup(`<strong>${place.name}</strong><br>📍 ${place.type}`);
        markersLayer.addLayer(marker);
    });

    if (places.length > 0) {
        const bounds = L.latLngBounds(places.map(p => [p.lat, p.lng]));
        if (userLocation) bounds.extend(userLocation);
        map.fitBounds(bounds, { padding: [50, 50] });
    }
}

// ===== ✅ البحث عن سفارة =====
function searchEmbassy() {
    const country = document.getElementById('country-input').value.trim();
    if (!country) {
        alert('{{ __('messages.emergency_enter_country') }}');
        return;
    }

    if (!userLocation) {
        alert('⚠️ {{ __('messages.emergency_locate_first') }}');
        return;
    }

    const resultsDiv = document.getElementById('embassy-results');
    const list = document.getElementById('embassy-list');
    resultsDiv.style.display = 'block';
    list.innerHTML = '<div class="text-center text-muted py-3"><span class="loading-spinner"></span> {{ __('messages.emergency_searching') }}</div>';

    fetch('{{ route("emergency.find-embassy") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({
            country: country,
            latitude: userLocation[0],
            longitude: userLocation[1]
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.embassies.length > 0) {
            list.innerHTML = data.embassies.map(e => `
                <div class="result-item" onclick="flyTo(${e.lat}, ${e.lng})">
                    <div class="name">🏛️ ${e.name}</div>
                    <div class="address">${e.address}</div>
                </div>
            `).join('');
        } else {
            list.innerHTML = `<p class="text-center text-muted py-3">❌ {{ __('messages.emergency_no_embassy', ['country' => '${country}']) }}</p>`;
        }
    })
    .catch(() => {
        list.innerHTML = '<p class="text-center text-danger py-3">⚠️ {{ __('messages.emergency_search_error') }}</p>';
    });
}

// ===== ✅ البحث عن أقرب مستشفى =====
function findNearestHospital() {
    if (!userLocation) {
        alert('⚠️ {{ __('messages.emergency_locate_first') }}');
        return;
    }

    const lat = userLocation[0];
    const lng = userLocation[1];
    const resultsDiv = document.getElementById('hospital-results');
    const list = document.getElementById('hospital-list');

    resultsDiv.style.display = 'block';
    list.innerHTML = `
        <div class="text-center text-muted py-3">
            <span class="loading-spinner"></span>
            <br>
            <span style="font-size: 13px; color: #888; margin-top: 8px; display: block;">{{ __('messages.emergency_searching_hospital') }}</span>
        </div>
    `;

    fetch('{{ route("emergency.find-hospital") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            latitude: lat,
            longitude: lng
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.hospitals && data.hospitals.length > 0) {
            list.innerHTML = `
                <div style="font-size: 13px; color: #27ae60; margin-bottom: 10px; padding: 8px 12px; background: rgba(39,174,96,0.05); border-radius: 8px;">
                    ✅ ${data.message || '{{ __('messages.emergency_found_hospitals') }} ' + data.hospitals.length}
                </div>
                ${data.hospitals.map(h => `
                    <div class="result-item" onclick="flyTo(${h.lat}, ${h.lng})">
                        <div class="name">${h.name}</div>
                        <div class="address">📍 ${h.address}</div>
                        <div class="d-flex justify-content-between align-items-center mt-1">
                            <span style="font-size: 12px; color: #888;">📏 ${h.distance_text}</span>
                            <span style="font-size: 12px; color: #888;">📞 ${h.phone}</span>
                        </div>
                    </div>
                `).join('')}
            `;

            if (data.hospitals.length > 0) {
                const first = data.hospitals[0];
                flyTo(first.lat, first.lng);
            }

        } else {
            list.innerHTML = `
                <div class="text-center py-4" style="color: #e74c3c;">
                    <div style="font-size: 40px; opacity: 0.3; margin-bottom: 10px;">🏥</div>
                    <div style="font-weight: 600; font-size: 16px;">{{ __('messages.emergency_no_hospital_found') }}</div>
                    <div style="font-size: 14px; color: #888; margin-top: 8px;">
                        ${data.message || '{{ __('messages.emergency_no_hospital_desc') }}'}
                    </div>
                    <div style="font-size: 13px; color: #aaa; margin-top: 6px;">
                        💡 {{ __('messages.emergency_no_hospital_hint') }}
                    </div>
                    <button onclick="locateMe()" class="btn btn-locate" style="margin-top: 12px; padding: 8px 24px; width: auto;">
                        <i class="fas fa-location-dot me-2"></i> {{ __('messages.emergency_update_location') }}
                    </button>
                </div>
            `;
        }
    })
    .catch(() => {
        list.innerHTML = `
            <div class="text-center py-4" style="color: #e74c3c;">
                <div style="font-size: 40px; opacity: 0.3; margin-bottom: 10px;">⚠️</div>
                <div style="font-weight: 600; font-size: 16px;">{{ __('messages.emergency_search_error_title') }}</div>
                <div style="font-size: 14px; color: #888; margin-top: 8px;">
                    {{ __('messages.emergency_search_error_desc') }}
                </div>
                <button onclick="findNearestHospital()" class="btn btn-service" style="margin-top: 12px; padding: 8px 24px; width: auto;">
                    <i class="fas fa-redo me-2"></i> {{ __('messages.emergency_retry') }}
                </button>
            </div>
        `;
    });
}

// ===== ✅ التحرك إلى موقع =====
function flyTo(lat, lng) {
    if (map) {
        map.flyTo([lat, lng], 16);
        const tempIcon = L.divIcon({
            html: '<div class="place-marker" style="background:#c0392b;"><i class="fas fa-flag"></i></div>',
            className: '',
            iconSize: [32, 32],
            iconAnchor: [16, 32],
        });
        L.marker([lat, lng], { icon: tempIcon }).addTo(map)
            .bindPopup('📍 {{ __('messages.emergency_selected_location') }}')
            .openPopup();
    }
}

// ===== ✅ تحميل الصفحة =====
document.addEventListener('DOMContentLoaded', function() {
    // ===== محاولة تحديد الموقع فوراً =====
    locateMe();
});
</script>
@endsection