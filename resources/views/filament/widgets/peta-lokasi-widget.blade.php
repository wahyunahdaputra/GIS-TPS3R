<x-filament-widgets::widget>
    <x-filament::card>
        <div class="flex justify-between items-center">
            <h2 class="text-lg font-semibold">Peta Lokasi & Pengangkutan</h2>
            <div>
                <x-filament::button
                    x-on:click="$dispatch('start-route-click')"
                    x-bind:disabled="!isMapReady || isRoutingActive"
                    icon="heroicon-o-truck"
                    color="success"
                >Mulai Rute
                    <span x-text="isRoutingActive ? 'Dalam Perjalanan...' : 'Mulai Rute Pengangkutan'"></span>
                </x-filament::button>
            </div>
        </div>
        
        <div class="mt-2 text-sm text-gray-600">
            <span x-show="isRoutingActive">
                Mode Pengangkutan Aktif.
            </span>
        </div>
        
        <div
            wire:ignore
            x-data="{
                allWarga: @js($this->allWarga),
                map: null,
                directionsControl: null,
                geolocateControl: null,
                isMapReady: false,
                isRoutingActive: @entangle('isRouting'),

                initMap: async function() {
                    if (document.getElementById('map')._mapboxgl) return;

                    const loadScript = (src) => new Promise(resolve => {
                        const script = document.createElement('script');
                        script.src = src; script.onload = resolve;
                        document.head.appendChild(script);
                    });
                    const loadCss = (href) => {
                        const link = document.createElement('link');
                        link.rel = 'stylesheet'; link.href = href;
                        document.head.appendChild(link);
                    };

                    loadCss('https://api.mapbox.com/mapbox-gl-js/v3.4.0/mapbox-gl.css');
                    loadCss('https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-directions/v4.3.1/mapbox-gl-directions.css');
                    await loadScript('https://api.mapbox.com/mapbox-gl-js/v3.4.0/mapbox-gl.js');
                    await loadScript('https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-directions/v4.3.1/mapbox-gl-directions.js');
                    await loadScript('//cdn.jsdelivr.net/npm/sweetalert2@11');
                    
                    mapboxgl.accessToken = 'pk.eyJ1IjoieW9uZ2lpMTExMjI0IiwiYSI6ImNtZXUwc2R4YzAyMmgybHIwMmg3aHlzNnYifQ.ah8qR0H-_DT-NHkBhR3Ytg';

                    window.triggerAngkut = (id, nama, lon, lat) => {
                        // Panggil fungsi Alpine dari sini
                        this.confirmAngkut(id, nama, lon, lat);
                    };
                    
                    this.map = new mapboxgl.Map({
                        container: 'map',
                        style: 'mapbox://styles/mapbox/satellite-streets-v12',
                        center: [122.529074, -4.012202],
                        zoom: 15
                    });

                    this.geolocateControl = new mapboxgl.GeolocateControl({
                        positionOptions: { enableHighAccuracy: true },
                        trackUserLocation: true,
                        showUserHeading: true
                    });
                    this.map.addControl(this.geolocateControl, 'bottom-right');
                    this.map.addControl(new mapboxgl.NavigationControl(), 'bottom-right');

                    this.directionsControl = new MapboxDirections({
                        accessToken: mapboxgl.accessToken,
                        unit: 'metric',
                        profile: 'mapbox/driving',
                        language: 'id',
                        interactive: true,
                        controls: { 
                            inputs: true,
                            instructions: true,
                            profileSwitcher: false
                        },
                        placeholderOrigin: 'Titik awal anda...', 
                        placeholderDestination: 'Titik tujuan anda...' 
                    });
                    this.map.addControl(this.directionsControl, 'top-left');

                    this.map.on('load', () => {
                        this.map.addSource('mapbox-traffic', { 'type': 'vector', 'url': 'mapbox://mapbox.mapbox-traffic-v1' });
                        this.map.addLayer({ 'id': 'traffic-layer', 'type': 'line', 'source': 'mapbox-traffic', 'source-layer': 'traffic', 'paint': { 'line-width': 2, 'line-color': [ 'case', ['==', ['get', 'congestion'], 'low'], '#4ade80', ['==', ['get', 'congestion'], 'moderate'], '#facc15', ['==', ['get', 'congestion'], 'heavy'], '#f87171', ['==', ['get', 'congestion'], 'severe'], '#ef4444', '#ef4444' ] } });
                        
                        this.addMarkersToMap();
                        this.isMapReady = true;

                        this.map.on('click', 'location-points', (e) => {
                            this.showPopup(e);
                        });

                        // Pointer cursor saat hover
                        this.map.on('mouseenter', 'location-points', () => {
                            this.map.getCanvas().style.cursor = 'pointer';
                        });
                        this.map.on('mouseleave', 'location-points', () => {
                            this.map.getCanvas().style.cursor = '';
                        });
                    });
                },

                startRouteClick: function() {
                    this.geolocateControl.trigger();
                    this.geolocateControl.once('geolocate', (e) => {
                        this.$wire.mulaiRuteDariGeolokasi(e.coords.longitude, e.coords.latitude);
                    });
                },

                setDirectionsInputs: function(originLon, originLat, destinationLon, destinationLat) {
                    if (!this.directionsControl) return;
                    
                    this.directionsControl.setOrigin([originLon, originLat]);

                    if (destinationLon && destinationLat) {
                        this.directionsControl.setDestination([destinationLon, destinationLat]);
                    } else {
                        this.directionsControl.setDestination('');
                    }
                    
                    const bounds = new mapboxgl.LngLatBounds();
                    bounds.extend([originLon, originLat]);
                    if (destinationLon && destinationLat) {
                        bounds.extend([destinationLon, destinationLat]);
                    }
                    this.map.fitBounds(bounds, { padding: 100 });
                },

                clearDirectionsInputs: function() {
                    if (this.directionsControl) {
                        this.directionsControl.removeRoutes();
                        this.directionsControl.setOrigin('');
                        this.directionsControl.setDestination('');
                    }
                },

                addMarkersToMap: function() {
                    if (!this.allWarga || this.allWarga.length === 0) return;

                    if (this.map.getLayer('location-points')) {
                        this.map.removeLayer('location-points');
                    }
                    if (this.map.getSource('locations')) {
                        this.map.removeSource('locations');
                    }

                    const geojson = {
                        type: 'FeatureCollection',
                        features: this.allWarga.map(w => ({
                            type: 'Feature',
                            geometry: { type: 'Point', coordinates: [w.longitude, w.latitude] },
                            properties: { ...w, marker_color: this.getMarkerColor(w.alamat, w.status_angkut_hari_ini) }
                        }))
                    };

                    this.map.addSource('locations', { type: 'geojson', data: geojson });
                    this.map.addLayer({
                        id: 'location-points',
                        type: 'circle',
                        source: 'locations',
                        paint: {
                            'circle-color': ['get', 'marker_color'],
                            'circle-radius': 8,
                            'circle-stroke-width': 2,
                            'circle-stroke-color': '#ffffff'
                        }
                    });
                },

                showPopup: function(e) {
                const coordinates = e.features[0].geometry.coordinates.slice();
                const props = e.features[0].properties;

                let htmlContent = `<div style='font-family: sans-serif; max-width: 220px;'>`;
                if (props.gambar) {
                    htmlContent += `<img src='/storage/${props.gambar}' onerror='this.style.display='none'' style='width:100%; height:120px; object-fit:cover; border-radius:4px; margin-bottom:8px;'>`;
                }
                htmlContent += `<h3 style='font-weight:bold; margin-bottom:4px;'>${props.nama_lokasi}</h3>`;
                htmlContent += `<p style='font-size:12px; color:#666; margin-bottom:12px;'>${props.alamat || '-'}</p>`;
                
                const btnId = `btn-angkut-${props.id_warga}`;
                
                if (this.isRoutingActive) {
                    if (props.status_angkut_hari_ini) {
                        htmlContent += `<button disabled style='width:100%; display: flex; align-items: center; justify-content: center; background-color:#9CA3AF; color:white; border:none; padding:6px; border-radius:4px; cursor:not-allowed; font-weight:bold;'>
                            <svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='currentColor' style='width: 1.25rem; height: 1.25rem; margin-right: 0.5rem;'>
                            <path fill-rule='evenodd' d='M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z' clip-rule='evenodd' />
                            </svg>
                            Sudah Diangkut
                        </button>`;
                    } else {
                        htmlContent += `<button id='${btnId}' style='width:100%; display: flex; align-items: center; justify-content: center; background-color:#10B981; color:white; border:none; padding:6px; border-radius:4px; cursor:pointer; font-weight:bold;'>
                            <svg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke-width='1.5' stroke='currentColor' style='width: 1.25rem; height: 1.25rem; margin-right: 0.5rem;'>
                            <path stroke-linecap='round' stroke-linejoin='round' d='M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.129a48.978 48.978 0 00-7.5 0c-.565.08-1.129.56-1.129 1.13v.96m0 0h11.25m-11.25 0V14.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H3.375z' />
                            </svg>
                            Tandai Diangkut
                        </button>`;
                    }
                } else {
                    htmlContent += `<p style='font-size:12px; color:#999;'>Mulai mode pengangkutan untuk menandai.</p>`;
                }
                htmlContent += `</div>`;

                const popup = new mapboxgl.Popup({ offset: 15, closeButton: true })
                    .setLngLat(coordinates)
                    .setHTML(htmlContent)
                    .addTo(this.map);

                if (this.isRoutingActive && !props.status_angkut_hari_ini) {
                    setTimeout(() => {
                        const btn = document.getElementById(btnId);
                        if (btn) {
                            btn.addEventListener('click', () => {
                                popup.remove();
                                this.confirmAngkut(props.id_warga, props.nama_lokasi, props.longitude, props.latitude);
                                });
                            }
                        }, 50);
                    }
                },

                confirmAngkut: function(idWarga, namaLokasi, lon, lat) {
    Swal.fire({
        title: 'Konfirmasi Pengangkutan',
        icon: 'question',
        html: `
            <div style='text-align: left; font-size: 14px; color: #4B5563; margin-top: 10px;'>
                <p style='margin-bottom: 15px;'>
                    Anda akan menandai sampah <strong>${namaLokasi}</strong> sudah diangkut. 
                    Silakan pilih jenis sampah yang telah diangkut.
                </p>
                
                <div style='display: flex; flex-direction: column; gap: 10px;'>
                    <label style='display: flex; align-items: center; padding: 12px; border: 1px solid #E5E7EB; border-radius: 8px; cursor: pointer; transition: all 0.2s;' 
                           onmouseover='this.style.borderColor='#10B981'; this.style.backgroundColor='#ECFDF5';' 
                           onmouseout='if(!this.querySelector('input').checked){this.style.borderColor='#E5E7EB'; this.style.backgroundColor='transparent';}'>
                        <input type='checkbox' id='swal-org' value='organik' 
                               style='transform: scale(1.3); accent-color: #10B981; margin-right: 12px; cursor: pointer;'
                               onchange='this.parentElement.style.borderColor = this.checked ? '#10B981' : '#E5E7EB'; this.parentElement.style.backgroundColor = this.checked ? '#ECFDF5' : 'transparent';'>
                        <span style='font-weight: 500; color: #111827; display: flex; align-items: center;'>
                            🌿 Sampah Organik
                        </span>
                    </label>

                    <label style='display: flex; align-items: center; padding: 12px; border: 1px solid #E5E7EB; border-radius: 8px; cursor: pointer; transition: all 0.2s;'
                           onmouseover='this.style.borderColor='#10B981'; this.style.backgroundColor='#ECFDF5';' 
                           onmouseout='if(!this.querySelector('input').checked){this.style.borderColor='#E5E7EB'; this.style.backgroundColor='transparent';}'>
                        <input type='checkbox' id='swal-anorg' value='anorganik' 
                               style='transform: scale(1.3); accent-color: #10B981; margin-right: 12px; cursor: pointer;'
                               onchange='this.parentElement.style.borderColor = this.checked ? '#10B981' : '#E5E7EB'; this.parentElement.style.backgroundColor = this.checked ? '#ECFDF5' : 'transparent';'>
                        <span style='font-weight: 500; color: #111827; display: flex; align-items: center;'>
                            ♻️ Sampah Anorganik
                        </span>
                    </label>

                    <label style='display: flex; align-items: center; padding: 12px; border: 1px solid #E5E7EB; border-radius: 8px; cursor: pointer; transition: all 0.2s;'
                           onmouseover='this.style.borderColor='#EF4444'; this.style.backgroundColor='#FEF2F2';' 
                           onmouseout='if(!this.querySelector('input').checked){this.style.borderColor='#E5E7EB'; this.style.backgroundColor='transparent';}'>
                        <input type='checkbox' id='swal-b3' value='B3' 
                               style='transform: scale(1.3); accent-color: #EF4444; margin-right: 12px; cursor: pointer;'
                               onchange='this.parentElement.style.borderColor = this.checked ? '#EF4444' : '#E5E7EB'; this.parentElement.style.backgroundColor = this.checked ? '#FEF2F2' : 'transparent';'>
                        <span style='font-weight: 500; color: #111827; display: flex; align-items: center;'>
                            ⚠️ Sampah B3 (Berbahaya)
                        </span>
                    </label>

                    <label style='display: flex; align-items: center; padding: 12px; border: 1px solid #E5E7EB; border-radius: 8px; cursor: pointer; transition: all 0.2s;'
                           onmouseover='this.style.borderColor='#6B7280'; this.style.backgroundColor='#F3F4F6';' 
                           onmouseout='if(!this.querySelector('input').checked){this.style.borderColor='#E5E7EB'; this.style.backgroundColor='transparent';}'>
                        <input type='checkbox' id='swal-none' value='tidak ada sampah' 
                               style='transform: scale(1.3); accent-color: #6B7280; margin-right: 12px; cursor: pointer;'
                               onchange='if(this.checked){ document.getElementById('swal-org').checked = false; document.getElementById('swal-anorg').checked = false; document.getElementById('swal-b3').checked = false; }'>
                        <span style='font-weight: 500; color: #111827; display: flex; align-items: center;'>⚪ Tidak Ada Sampah</span>
                    </label>
                </div>
            </div>
        `,
        showCancelButton: true,
        confirmButtonColor: '#10B981',
        cancelButtonColor: '#EF4444',
        confirmButtonText: 'Simpan & Lanjut',
        cancelButtonText: 'Batal',
        reverseButtons: true, // Posisi tombol 'Batal' di kiri, 'Simpan' di kanan
        focusConfirm: false,
        preConfirm: () => {
            const selected = [];
            if (document.getElementById('swal-none').checked) {
                selected.push('tidak ada sampah');
            } else {
                if (document.getElementById('swal-org').checked) selected.push('organik');
                if (document.getElementById('swal-anorg').checked) selected.push('anorganik');
                if (document.getElementById('swal-b3').checked) selected.push('B3');
            }

            if (selected.length === 0) {
                Swal.showValidationMessage('Mohon pilih minimal satu jenis sampah!');
                return false;
            }
            return selected;
        }
    }).then((result) => {
        if (result.isConfirmed && result.value) {
            this.$wire.tandaiSudahDiangkut(idWarga, result.value, lon, lat);
        }
    });
},

                getMarkerColor: function(alamat, status) {
                    if (status) return '#4B5563'; // Abu-abu tua jika sudah diangkut
                    if (!alamat) return '#999999';
                    const blok = alamat.split('/')[0].trim().toUpperCase();
                    if (['BLOK A','BLOK B','BLOK C','BLOK D'].includes(blok)) return '#3498DB';
                    if (['BLOK E','BLOK F','BLOK G','BLOK H'].includes(blok)) return '#E74C3C';
                    if (['BLOK I','BLOK J','BLOK K','BLOK L'].includes(blok)) return '#2ECC71';
                    if (['BLOK M','BLOK N','BLOK O','BLOK P'].includes(blok)) return '#F1C40F';
                    return '#9B59B6';
                }
            }"
            x-on:start-route-click.window="startRouteClick()"
            x-on:set-directions-inputs.window="setDirectionsInputs($event.detail.originLon, $event.detail.originLat, $event.detail.destinationLon, $event.detail.destinationLat)"
            x-on:clear-directions-inputs.window="clearDirectionsInputs()"
            x-on:lokasi-updated.window="allWarga = $event.detail.lokasiWarga; addMarkersToMap()"
            x-init="initMap()"
        >
            <div id='map' style='height: 600px;' class="mt-4 rounded-md shadow-sm border border-gray-200"></div>

            <div class="mt-4 pt-4 border-t border-gray-200">
                <div class="grid grid-cols-2 gap-x-6 gap-y-4">
                    <div>
                        <h4 class="text-md font-semibold mb-2 text-gray-700">Keterangan Blok</h4>
                        <div class="flex flex-col space-y-2">
                            <div><span style="background-color: #3498DB;" class="w-4 h-4 rounded mr-2 border inline-block align-middle"></span><span class="text-sm text-gray-600 align-middle"> Blok A - D (Biru)</span></div>
                            <div><span style="background-color: #E74C3C;" class="w-4 h-4 rounded mr-2 border inline-block align-middle"></span><span class="text-sm text-gray-600 align-middle"> Blok E - H (Merah)</span></div>
                            <div><span style="background-color: #2ECC71;" class="w-4 h-4 rounded mr-2 border inline-block align-middle"></span><span class="text-sm text-gray-600 align-middle"> Blok I - L (Hijau)</span></div>
                            <div><span style="background-color: #F1C40F;" class="w-4 h-4 rounded mr-2 border inline-block align-middle"></span><span class="text-sm text-gray-600 align-middle"> Blok M - P (Kuning)</span></div>
                            <div><span style="background-color: #9B59B6;" class="w-4 h-4 rounded mr-2 border inline-block align-middle"></span><span class="text-sm text-gray-600 align-middle"> Blok Q - Z (Ungu)</span></div>
                            <div><span style="background-color: #CCCCCC;" class="w-4 h-4 rounded mr-2 border inline-block align-middle"></span><span class="text-sm text-gray-600 align-middle"> Blok Lainnya (Abu-abu)</span></div>
                            <div class="pt-1 border-t mt-2">
                                <span style="background-color: #4B5563;" class="w-4 h-4 rounded mr-2 border inline-block align-middle"></span>
                                <span class="text-sm font-bold text-gray-700 align-middle italic"> Sudah Diangkut Hari Ini (Non-aktif)</span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-md font-semibold mb-2 text-gray-700">Keterangan Lalu Lintas</h4>
                        <div class="flex flex-col space-y-2">
                            <div><span style="background-color: #4ade80;" class="w-4 h-4 mr-2 inline-block align-middle"></span><span class="text-sm text-gray-600 align-middle"> Lancar</span></div>
                            <div><span style="background-color: #facc15;" class="w-4 h-4 mr-2 inline-block align-middle"></span><span class="text-sm text-gray-600 align-middle"> Sedang</span></div>
                            <div><span style="background-color: #f87171;" class="w-4 h-4 mr-2 inline-block align-middle"></span><span class="text-sm text-gray-600 align-middle"> Padat</span></div>
                            <div><span style="background-color: #ef4444;" class="w-4 h-4 mr-2 inline-block align-middle"></span><span class="text-sm text-gray-600 align-middle"> Macet Parah</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-filament::card>
</x-filament-widgets::widget>