import React, { useEffect, useRef, useState } from 'react';

const loadScript = (src) => new Promise((resolve, reject) => {
    if (document.querySelector(`script[src="${src}"]`)) return resolve();
    const script = document.createElement('script');
    script.src = src;
    script.onload = () => resolve();
    script.onerror = () => reject(new Error(`Gagal memuat skrip ${src}`));
    document.head.appendChild(script);
});

const loadCss = (href) => {
    if (document.querySelector(`link[href="${href}"]`)) return;
    const link = document.createElement('link');
    link.rel = 'stylesheet';
    link.href = href;
    document.head.appendChild(link);
};

const getMarkerColor = (alamat) => {
    if (!alamat) return '#CCCCCC'; 
    const blok = (alamat.split('/')[0] || '').trim().toUpperCase();

    if (['BLOK A', 'BLOK B', 'BLOK C', 'BLOK D'].includes(blok)) return '#3498DB'; // Biru
    if (['BLOK E', 'BLOK F', 'BLOK G', 'BLOK H'].includes(blok)) return '#E74C3C'; // Merah
    if (['BLOK I', 'BLOK J', 'BLOK K', 'BLOK L'].includes(blok)) return '#2ECC71'; // Hijau
    if (['BLOK M', 'BLOK N', 'BLOK O', 'BLOK P'].includes(blok)) return '#F1C40F'; // Kuning
    return '#9B59B6'; // Ungu
};


const Portfolio = () => {
    const mapContainer = useRef(null);
    const map = useRef(null);
    const [lokasiWarga, setLokasiWarga] = useState([]);
    const [isLoading, setIsLoading] = useState(true);
    const [isMapReady, setIsMapReady] = useState(false);

    useEffect(() => {
        async function fetchData() {
            try {
                const response = await fetch('/api/warga'); 
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                const data = await response.json();
                const dataWithId = data.map(w => ({ ...w, id: w.id_warga || w.id }));
                setLokasiWarga(Array.isArray(dataWithId) ? dataWithId : []);
            } catch (error) {
                console.error("Gagal mengambil data lokasi dari API:", error);
                setLokasiWarga([]); 
            } finally {
                setIsLoading(false);
            }
        }
        fetchData();
    }, []); 

    useEffect(() => {
        if (map.current || !mapContainer.current || isLoading) return; 

        const initMap = async () => {
            try {
                loadCss('https://api.mapbox.com/mapbox-gl-js/v3.4.0/mapbox-gl.css');
                await loadScript('https://api.mapbox.com/mapbox-gl-js/v3.4.0/mapbox-gl.js');
                await loadScript('https://unpkg.com/@turf/turf@6/turf.min.js');
                
                window.mapboxgl.accessToken = 'pk.eyJ1IjoieW9uZ2lpMTExMjI0IiwiYSI6ImNtZXUwc2R4YzAyMmgybHIwMmg3aHlzNnYifQ.ah8qR0H-_DT-NHkBhR3Ytg';

                map.current = new window.mapboxgl.Map({
                    container: mapContainer.current,
                    style: 'mapbox://styles/mapbox/satellite-streets-v12',
                    center: [122.529074, -4.012202],
                    zoom: 15
                });

                const geolocate = new mapboxgl.GeolocateControl({
                    positionOptions: { enableHighAccuracy: true },
                    trackUserLocation: true
                });
                const nav = new mapboxgl.NavigationControl();
                map.current.addControl(geolocate, 'top-right')
                map.current.addControl(nav, 'top-right');

                geolocate.on('geolocate', (e) => {
                    const userLocation = [e.coords.longitude, e.coords.latitude];
                    const radiusKm = 0.1; 
                    if (window.turf) {
                        const buffer = window.turf.buffer(window.turf.point(userLocation), radiusKm, { units: 'kilometers' });
                        if (map.current.getSource('radius-source')) {
                            map.current.getSource('radius-source').setData(buffer);
                        } else {
                            map.current.addSource('radius-source', { type: 'geojson', data: buffer });
                            const beforeId = map.current.getLayer('location-points') ? 'location-points' : null;
                            map.current.addLayer({ id: 'radius-layer', type: 'fill', source: 'radius-source', paint: { 'fill-color': '#3498db', 'fill-opacity': 0.3, 'fill-outline-color': '#3498db' }}, beforeId); 
                        }
                    }
                });

                map.current.on('load', () => {
                    map.current.addSource('mapbox-traffic', { 'type': 'vector', 'url': 'mapbox://mapbox.mapbox-traffic-v1' });
                    map.current.addLayer({ 'id': 'traffic-layer', 'type': 'line', 'source': 'mapbox-traffic', 'source-layer': 'traffic', 'paint': { 'line-width': 2, 'line-color': [ 'case', ['==', ['get', 'congestion'], 'low'], '#4ade80', ['==', ['get', 'congestion'], 'moderate'], '#facc15', ['==', ['get', 'congestion'], 'heavy'], '#f87171', ['==', ['get', 'congestion'], 'severe'], '#ef4444', '#ef4444' ] } });
                    
                    setIsMapReady(true);
                });

            } catch (error) {
                console.error("Gagal menginisialisasi peta:", error);
            }
        };

        initMap();

        return () => {
            if (map.current) {
                map.current.remove();
                map.current = null;
                setIsMapReady(false);
            }
        };
    }, [isLoading]); 

    useEffect(() => {
        if (!isMapReady || !map.current || !lokasiWarga) return;

        const geojsonFeatures = lokasiWarga.map(warga => ({
            type: 'Feature',
            geometry: {
                type: 'Point',
                coordinates: [warga.longitude, warga.latitude] 
            },
            properties: {
                id_warga: warga.id_warga || warga.id,
                nama_lokasi: warga.nama_warga || warga.nama_lokasi,
                alamat: warga.alamat,
                gambar: warga.gambar,
                marker_color: getMarkerColor(warga.alamat),
                tgl_pengangkutan: warga.tgl_pengangkutan 
            }
        }));
        
        if (map.current.getSource('locations')) {
            map.current.getSource('locations').setData({ type: 'FeatureCollection', features: geojsonFeatures });
        } else {
            map.current.addSource('locations', {
                type: 'geojson',
                data: { type: 'FeatureCollection', features: geojsonFeatures }
            });
        }
        if (!map.current.getLayer('location-points')) {
            map.current.addLayer({
                id: 'location-points',
                type: 'circle',
                source: 'locations',
                paint: {
                    'circle-radius': 7,
                    'circle-color': ['get', 'marker_color'], 
                    'circle-stroke-width': 2,
                    'circle-stroke-color': '#ffffff'
                }
            });
        }

        const popupClickHandler = (e) => {
            if (!e.features || e.features.length === 0) return;

            const coordinates = e.features[0].geometry.coordinates.slice();
            const properties = e.features[0].properties;
            const isSudahDiangkut = !!properties.tgl_pengangkutan;

            const popupContent = document.createElement('div');
            popupContent.style.fontFamily = 'sans-serif';
            popupContent.style.maxWidth = '250px';

            const createPlaceholder = (text) => {
                const placeholder = document.createElement('div');
                placeholder.textContent = text;
                placeholder.style.cssText = 'width: 100%; height: 150px; background-color: #eee; display: flex; align-items: center; justify-content: center; color: #888; font-size: 12px; margin-bottom: 10px; border-radius: 4px;';
                return placeholder;
            };

            if (properties.gambar) {
                const img = document.createElement('img');
                img.src = '/storage/' + properties.gambar; 
                img.style.cssText = 'width: 100%; height: 150px; object-fit: cover; margin-bottom: 10px; border-radius: 4px;';
                img.onerror = function() {
                    this.style.display = 'none';
                    popupContent.insertBefore(createPlaceholder('Gagal memuat gambar'), popupContent.firstChild);
                };
                popupContent.appendChild(img);
            } else {
                popupContent.appendChild(createPlaceholder('Gambar tidak tersedia'));
            }

            const nama = document.createElement('b');
            nama.textContent = properties.nama_lokasi;
            popupContent.appendChild(nama);

            const alamat = document.createElement('p');
            alamat.textContent = 'Alamat: ' + (properties.alamat || 'Tidak ada data');
            alamat.style.cssText = 'margin-top: 5px; font-size: 12px; color: #555;';
            popupContent.appendChild(alamat);

            const statusIndicator = document.createElement('div'); 
            const svgIconCheck = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 18px; height: 18px; margin-right: 8px;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>`;
            const svgIconCross = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 18px; height: 18px; margin-right: 8px;"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>`;
            statusIndicator.style.cssText = 'margin-top: 15px; padding: 8px 12px; font-size: 12px; font-weight: 500; color: white; border: none; border-radius: 4px; cursor: default; display: flex; align-items: center; justify-content: center; width: 100%;';

            if (isSudahDiangkut) {
                statusIndicator.innerHTML = `${svgIconCheck} Sudah Diangkut`;
                statusIndicator.style.backgroundColor = '#10B981'; // Hijau
            } else {
                statusIndicator.innerHTML = `${svgIconCross} Belum Diangkut`;
                statusIndicator.style.backgroundColor = '#E74C3C'; // Merah
            }
            
            popupContent.appendChild(statusIndicator); 

            new window.mapboxgl.Popup({ offset: 15, closeButton: true, closeOnClick: true })
                .setLngLat(coordinates)
                .setDOMContent(popupContent) 
                .addTo(map.current);
        };

        map.current.on('click', 'location-points', popupClickHandler);
        map.current.on('mouseenter', 'location-points', () => { map.current.getCanvas().style.cursor = 'pointer'; });
        map.current.on('mouseleave', 'location-points', () => { map.current.getCanvas().style.cursor = ''; });

        return () => {
            if (map.current) {
                map.current.off('click', 'location-points', popupClickHandler);
                map.current.off('mouseenter', 'location-points');
                map.current.off('mouseleave', 'location-points');
            }
        };

    }, [isMapReady, lokasiWarga]); 

    return (
        <div className="w-full mx-auto px-4 py-35 relative z-10" id="peta">
            <div className="text-center mb-12">
                <h2 className="text-4xl font-bold text-gray-800">
                    Peta Sebaran Lokasi Warga
                </h2>
                <div className="w-24 h-1 bg-green-500 mx-auto mt-6"></div>
                <p className="font-normal text-[16px] max-sm:text-[14px] pt-4 mt-2 text-gray-500">
                    Peta ini memvisualisasikan data lokasi terkini dari seluruh warga yang terdaftar<br></br>
                    untuk memudahkan pemantauan dan pengelolaan jangkauan layanan.
                </p>
            </div>

            <div className="rounded-lg shadow-lg overflow-hidden"> 

                {isLoading ? (
                    <div style={{ height: '600px', display: 'flex', alignItems: 'center', justifyContent: 'center', backgroundColor: '#f0f0f0' }}>
                        <div className="flex flex-col justify-center items-center">
                          <div 
                            className="w-12 h-12 rounded-full animate-spin
                                      border-4 border-solid border-green-500 border-t-transparent"
                          ></div>
                          <p className="text-lg text-gray-600 mt-4">Memuat Peta dan Data Lokasi...</p> 
                        </div>
                    </div>
                ) : (
                    <div ref={mapContainer} style={{ height: '600px', width: '100%' }}></div>
                )}
            </div>

            <div className="mt-4 pt-4 border-t border-gray-200">
 
              <div className="grid grid-cols-2 gap-x-6 gap-y-4">
                
                <div>
                  <h4 className="text-md font-semibold mb-2 text-gray-700">Keterangan Blok</h4>
                  <div className="flex flex-col space-y-2">
                    <div>
                      <span style={{ backgroundColor: '#3498DB' }} className="w-4 h-4 rounded mr-2 border inline-block align-middle"></span>
                      <span className="text-sm text-gray-600 align-middle">Blok A - D (Biru)</span>
                    </div>
                    <div>
                      <span style={{ backgroundColor: '#E74C3C' }} className="w-4 h-4 rounded mr-2 border inline-block align-middle"></span>
                      <span className="text-sm text-gray-600 align-middle">Blok E - H (Merah)</span>
                    </div>
                    <div>
                      <span style={{ backgroundColor: '#2ECC71' }} className="w-4 h-4 rounded mr-2 border inline-block align-middle"></span>
                      <span className="text-sm text-gray-600 align-middle">Blok I - L (Hijau)</span>
                    </div>
                    <div>
                      <span style={{ backgroundColor: '#F1C40F' }} className="w-4 h-4 rounded mr-2 border inline-block align-middle"></span>
                      <span className="text-sm text-gray-600 align-middle">Blok M - P (Kuning)</span>
                    </div>
                    <div>
                      <span style={{ backgroundColor: '#9B59B6' }} className="w-4 h-4 rounded mr-2 border inline-block align-middle"></span>
                      <span className="text-sm text-gray-600 align-middle">Blok Q - Z (Ungu)</span>
                    </div>
                    <div>
                      <span style={{ backgroundColor: '#CCCCCC' }} className="w-4 h-4 rounded mr-2 border inline-block align-middle"></span>
                      <span className="text-sm text-gray-600 align-middle">Blok Lainnya (Abu-abu)</span>
                    </div>
                  </div>
                </div>

                <div>
                  <h4 className="text-md font-semibold mb-2 text-gray-700">Keterangan Lalu Lintas</h4>
                  <div className="flex flex-col space-y-2">
                    <div>
                      <span style={{ backgroundColor: '#4ade80' }} className="w-4 h-4 mr-2 inline-block align-middle"></span>
                      <span className="text-sm text-gray-600 align-middle">Lancar</span>
                    </div>
                    <div>
                      <span style={{ backgroundColor: '#facc15' }} className="w-4 h-4 mr-2 inline-block align-middle"></span>
                      <span className="text-sm text-gray-600 align-middle">Sedang</span>
                    </div>
                    <div>
                      <span style={{ backgroundColor: '#f87171' }} className="w-4 h-4 mr-2 inline-block align-middle"></span>
                      <span className="text-sm text-gray-600 align-middle">Padat</span>
                    </div>
                    <div>
                      <span style={{ backgroundColor: '#ef4444' }} className="w-4 h-4 mr-2 inline-block align-middle"></span>
                      <span className="text-sm text-gray-600 align-middle">Macet Parah</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

        </div>
    );
};

export default Portfolio;