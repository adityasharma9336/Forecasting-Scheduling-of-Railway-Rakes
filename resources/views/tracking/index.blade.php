<x-app-layout>
    <style>
        /* Custom scrollbar for data density */
        .tracking-scrollbar::-webkit-scrollbar { width: 4px; }
        .tracking-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .tracking-scrollbar::-webkit-scrollbar-thumb { background: #32353c; border-radius: 10px; }
        
        /* Pulse Animation for Live Nodes */
        @keyframes pulse-glow {
            0% { box-shadow: 0 0 0 0 rgba(76, 215, 246, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(76, 215, 246, 0); }
            100% { box-shadow: 0 0 0 0 rgba(76, 215, 246, 0); }
        }
        .pulse-active { animation: pulse-glow 2s infinite; }
        
        .dark-popup .leaflet-popup-content-wrapper, .dark-popup .leaflet-popup-tip {
            background: rgba(30, 41, 59, 0.95);
            color: #e1e2ec;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
        }
        
        /* Map scanning effect */
        .scanline {
            width: 100%;
            height: 2px;
            background: linear-gradient(to right, transparent, #4cd7f6, transparent);
            opacity: 0.1;
            position: absolute;
            top: 0;
            animation: scan 8s linear infinite;
        }
        @keyframes scan {
            0% { top: 0; }
            100% { top: 100%; }
        }
    </style>

    <div class="-mx-container-margin -my-lg h-[calc(100vh-64px)] relative overflow-hidden bg-background tracking-container text-on-surface font-body-md">
        
        <!-- MAP CANVAS -->
        <div class="absolute inset-0 z-0 bg-background" id="tracking-map"></div>
        <div class="absolute inset-0 z-0 pointer-events-none">
            <div class="scanline"></div>
        </div>

        <!-- FLOATING HUD CONTROLS -->
        <div class="absolute top-4 left-4 z-10 space-y-2">
            <div class="bg-surface-container-low/80 backdrop-blur border border-outline-variant/20 p-4 rounded-xl flex flex-col gap-3">
                <h3 class="font-label-md text-primary uppercase tracking-wider text-[10px] m-0">Active Filters</h3>
                <div class="flex flex-wrap gap-2">
                    <button class="bg-secondary/20 text-secondary border border-secondary/30 px-3 py-1 rounded-full text-[11px] font-medium flex items-center gap-1 cursor-pointer">
                        Freight <span class="material-symbols-outlined text-[14px]">close</span>
                    </button>
                    <button class="bg-surface-container-highest text-on-surface-variant border border-outline-variant/30 px-3 py-1 rounded-full text-[11px] font-medium cursor-pointer">
                        Passenger
                    </button>
                </div>
            </div>
            <div class="bg-surface-container-low/80 backdrop-blur border border-outline-variant/20 p-1 rounded-lg flex flex-col items-center">
                <button class="p-2 bg-transparent border-0 text-on-surface hover:bg-surface-container-highest rounded-md transition-colors cursor-pointer flex items-center justify-center"><span class="material-symbols-outlined">add</span></button>
                <div class="h-px w-4 bg-outline-variant/30 my-1"></div>
                <button class="p-2 bg-transparent border-0 text-on-surface hover:bg-surface-container-highest rounded-md transition-colors cursor-pointer flex items-center justify-center"><span class="material-symbols-outlined">remove</span></button>
                <div class="h-px w-4 bg-outline-variant/30 my-1"></div>
                <button class="p-2 bg-transparent border-0 text-on-surface hover:bg-surface-container-highest rounded-md transition-colors cursor-pointer flex items-center justify-center"><span class="material-symbols-outlined">my_location</span></button>
            </div>
        </div>

        <!-- LIVE ETA SIDEBAR (Asymmetric Overlay) -->
        <aside class="absolute top-4 bottom-4 right-4 w-80 bg-surface-container-low/60 backdrop-blur-2xl border border-outline-variant/20 rounded-2xl flex flex-col overflow-hidden z-20 shadow-2xl">
            <div class="p-4 border-b border-outline-variant/20 flex justify-between items-center">
                <h2 class="font-headline-sm text-[16px] text-on-surface flex items-center gap-2 m-0">
                    <span class="material-symbols-outlined text-secondary">schedule</span> Live Arrivals
                </h2>
                <span class="bg-secondary/10 text-secondary text-[10px] px-2 py-0.5 rounded uppercase font-bold tracking-tighter">Live</span>
            </div>
            <div class="flex-1 overflow-y-auto p-4 space-y-4 tracking-scrollbar">
                <!-- ETA Item 1 -->
                <div class="bg-surface-container-high/50 p-3 rounded-xl border-l-4 border-secondary hover:bg-surface-container-high transition-colors cursor-pointer group">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <p class="text-secondary font-bold text-[14px] m-0">TR-402 (Express)</p>
                            <p class="text-on-surface-variant text-[11px] m-0">Route: North-South Corridor</p>
                        </div>
                        <div class="text-right">
                            <p class="font-headline-sm text-secondary text-[18px] m-0 countdown-timer">02:45</p>
                            <p class="text-[10px] text-on-surface-variant uppercase m-0">Countdown</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 text-[11px] text-on-surface-variant">
                        <span class="material-symbols-outlined text-[14px]">train</span>
                        <span>ETA: Central Junction (P4)</span>
                    </div>
                </div>
                <!-- ETA Item 2 (Risk) -->
                <div class="bg-surface-container-high/50 p-3 rounded-xl border-l-4 border-tertiary hover:bg-surface-container-high transition-colors cursor-pointer">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <p class="text-tertiary font-bold text-[14px] m-0">TR-882 (Freight)</p>
                            <p class="text-on-surface-variant text-[11px] m-0">Route: East Link</p>
                        </div>
                        <div class="text-right">
                            <p class="font-headline-sm text-tertiary text-[18px] m-0 countdown-timer">08:12</p>
                            <p class="text-[10px] text-on-surface-variant uppercase m-0">Countdown</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 text-[11px] text-on-surface-variant">
                        <span class="material-symbols-outlined text-[14px]">warning</span>
                        <span>Signaling Delay Risk (+3m)</span>
                    </div>
                </div>
                <!-- ETA Item 3 (Delayed) -->
                <div class="bg-error/5 p-3 rounded-xl border-l-4 border-error border-r border-t border-b border-error/10 hover:bg-error/10 transition-colors cursor-pointer">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <p class="text-error font-bold text-[14px] m-0">TR-119 (Commuter)</p>
                            <p class="text-on-surface-variant text-[11px] m-0">Route: Coastal Line</p>
                        </div>
                        <div class="text-right">
                            <p class="font-headline-sm text-error text-[18px] m-0">HELD</p>
                            <p class="text-[10px] text-on-surface-variant uppercase m-0">Status</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 text-[11px] text-error">
                        <span class="material-symbols-outlined text-[14px]">error</span>
                        <span>Track Obstruction Detected</span>
                    </div>
                </div>
                <!-- More Items (Simulated) -->
                <div class="bg-surface-container-high/50 p-3 rounded-xl border-l-4 border-outline-variant/30 opacity-60">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <p class="text-on-surface-variant font-bold text-[14px] m-0">TR-551 (Logistics)</p>
                            <p class="text-on-surface-variant text-[11px] m-0">Route: Inner Loop</p>
                        </div>
                        <div class="text-right">
                            <p class="font-headline-sm text-on-surface-variant text-[18px] m-0">14:30</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- BOTTOM STATS IN SIDEBAR -->
            <div class="p-4 bg-surface-container-highest/50 border-t border-outline-variant/20">
                <div class="grid grid-cols-2 gap-3">
                    <div class="bg-surface-container p-2 rounded-lg">
                        <p class="text-[10px] text-on-surface-variant uppercase m-0">Active Trains</p>
                        <p class="font-headline-md text-[20px] text-primary m-0">142</p>
                    </div>
                    <div class="bg-surface-container p-2 rounded-lg">
                        <p class="text-[10px] text-on-surface-variant uppercase m-0">Network Load</p>
                        <p class="font-headline-md text-[20px] text-secondary m-0">78%</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- MAP LEGEND -->
        <div class="absolute bottom-4 left-4 z-10 bg-surface-container-low/80 backdrop-blur border border-outline-variant/20 p-4 rounded-xl">
            <h3 class="font-label-md text-primary uppercase tracking-wider text-[10px] mb-3 m-0">Network Status Key</h3>
            <div class="grid grid-cols-2 gap-x-6 gap-y-2">
                <div class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full bg-secondary"></div>
                    <span class="text-[11px] text-on-surface-variant">On Time</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full bg-tertiary"></div>
                    <span class="text-[11px] text-on-surface-variant">Delay Risk</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full bg-error"></div>
                    <span class="text-[11px] text-on-surface-variant">Delayed</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full bg-outline"></div>
                    <span class="text-[11px] text-on-surface-variant">Maintenance</span>
                </div>
            </div>
        </div>

    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Update time for the countdowns every minute (simulated logic)
            const timers = document.querySelectorAll('.countdown-timer');
            setInterval(() => {
                timers.forEach(timer => {
                    if (timer.textContent.includes(':')) {
                        let parts = timer.textContent.split(':');
                        let mins = parseInt(parts[0]);
                        let secs = parseInt(parts[1]);
                        
                        if (secs > 0) {
                            secs--;
                        } else if (mins > 0) {
                            mins--;
                            secs = 59;
                        }
                        
                        timer.textContent = `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
                    }
                });
            }, 1000);

            // Simulate train movement visually across the SVG tracks
            const trains = document.querySelectorAll('.pulse-active');
            trains.forEach(train => {
                let currentLeft = parseFloat(train.parentElement.style.left);
                setInterval(() => {
                    currentLeft += 0.05;
                    if (currentLeft > 100) currentLeft = 0;
                    train.parentElement.style.left = currentLeft + '%';
                }, 100);
            });

            // Initialize Leaflet Live Tracking Map
            if (typeof L !== 'undefined' && document.getElementById('tracking-map')) {
                const liveMap = L.map('tracking-map', {
                    zoomControl: false,
                    attributionControl: false
                }).setView([22.5, 78.0], 5);
                
                const getTileUrl = (theme) => {
                    return theme === 'light' 
                        ? 'https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png'
                        : 'https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png';
                };

                const currentTheme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
                const tileLayer = L.tileLayer(getTileUrl(currentTheme), { maxZoom: 19 }).addTo(liveMap);
                
                // Listen for theme changes to swap tiles
                window.addEventListener('theme-changed', (e) => {
                    tileLayer.setUrl(getTileUrl(e.detail.theme));
                });

                // Add zoom control at bottom-right
                L.control.zoom({ position: 'bottomright' }).addTo(liveMap);
                
                const movingIcon = L.divIcon({ html: '<div class="w-4 h-4 bg-secondary rounded-full pulse-active shadow-[0_0_15px_rgba(76,215,246,0.6)]"></div>', className: '', iconSize: [16, 16], iconAnchor: [8, 8] });
                const delayIcon = L.divIcon({ html: '<div class="w-4 h-4 bg-error rounded-full shadow-[0_0_15px_rgba(255,180,171,0.6)]"></div>', className: '', iconSize: [16, 16], iconAnchor: [8, 8] });
                const riskIcon = L.divIcon({ html: '<div class="w-4 h-4 bg-tertiary rounded-full shadow-[0_0_15px_rgba(255,183,134,0.6)]"></div>', className: '', iconSize: [16, 16], iconAnchor: [8, 8] });

                L.marker([28.6, 77.2], {icon: movingIcon}).addTo(liveMap).bindPopup('<b class="text-on-surface">TR-402 (Express)</b><br><span class="text-secondary text-[11px]">124km/h - On Time</span>', {className: 'dark-popup'});
                L.marker([19.0, 72.8], {icon: delayIcon}).addTo(liveMap).bindPopup('<b class="text-on-surface">TR-119 (Commuter)</b><br><span class="text-error text-[11px]">STOPPED - Track Obstruction</span>', {className: 'dark-popup'}).openPopup();
                L.marker([22.5, 88.3], {icon: riskIcon}).addTo(liveMap).bindPopup('<b class="text-on-surface">TR-882 (Freight)</b><br><span class="text-tertiary text-[11px]">88km/h - Delay Risk</span>', {className: 'dark-popup'});

                // Fix for initial load rendering
                setTimeout(() => liveMap.invalidateSize(), 500);
            }
        });
    </script>
    @endpush
</x-app-layout>
