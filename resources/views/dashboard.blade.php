<x-app-layout>
    <!-- Header Section -->
    <header class="flex justify-between items-end mb-lg">
        <div>
            <h2 class="font-headline-lg text-headline-lg text-on-surface m-0">Operational Overview</h2>
            <p class="font-body-md text-body-md text-on-surface-variant m-0 mt-1">System performance: Optimal (94.2%)</p>
        </div>
        <div class="flex gap-xs">
            <button class="bg-surface-container-high border border-outline-variant/30 px-4 py-2 rounded-lg font-label-md text-label-md text-on-surface flex items-center gap-2 hover:bg-surface-container-highest transition-colors">
                <span class="material-symbols-outlined text-[18px]">download</span> Export Report
            </button>
            <button class="bg-secondary-container text-on-secondary-container border-0 px-4 py-2 rounded-lg font-label-md text-label-md flex items-center gap-2 hover:brightness-110 transition-all">
                <span class="material-symbols-outlined text-[18px]">refresh</span> Sync Realtime
            </button>
        </div>
    </header>

    <!-- KPI Grid -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-md mb-lg">
        <a href="{{ route('trains.index') }}" class="glass-panel p-md rounded-xl relative overflow-hidden group no-underline block">
            <div class="absolute top-0 right-0 w-24 h-24 bg-primary/5 -mr-12 -mt-12 rounded-full blur-3xl group-hover:bg-primary/10 transition-all"></div>
            <div class="flex justify-between items-start mb-sm">
                <span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Active Trains</span>
                <span class="material-symbols-outlined text-primary">train</span>
            </div>
            <div class="font-headline-md text-headline-md text-on-surface mb-xs">1,284</div>
            <div class="font-label-sm text-label-sm text-secondary flex items-center gap-1 m-0">
                <span class="material-symbols-outlined text-[14px]">arrow_upward</span> +2.4% vs last hour
            </div>
        </a>

        <a href="{{ route('rakes.index') }}" class="glass-panel p-md rounded-xl relative overflow-hidden group no-underline block">
            <div class="flex justify-between items-start mb-sm">
                <span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Available Rakes</span>
                <span class="material-symbols-outlined text-secondary">inventory_2</span>
            </div>
            <div class="font-headline-md text-headline-md text-on-surface mb-xs">42</div>
            <div class="font-label-sm text-label-sm text-on-surface-variant m-0">6 Reserved for Peak</div>
        </a>

        <a href="{{ route('routes.index') }}" class="glass-panel p-md rounded-xl relative overflow-hidden group no-underline block">
            <div class="flex justify-between items-start mb-sm">
                <span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Delayed Routes</span>
                <span class="material-symbols-outlined text-error">timer_off</span>
            </div>
            <div class="font-headline-md text-headline-md text-error mb-xs">8%</div>
            <div class="font-label-sm text-label-sm text-error/80 flex items-center gap-1 m-0">
                <span class="material-symbols-outlined text-[14px]">warning</span> Critical in Sector B-12
            </div>
        </a>

        <a href="{{ route('maintenance.index') }}" class="glass-panel p-md rounded-xl relative overflow-hidden group no-underline block">
            <div class="flex justify-between items-start mb-sm">
                <span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Maint. Alerts</span>
                <span class="material-symbols-outlined text-tertiary">build_circle</span>
            </div>
            <div class="font-headline-md text-headline-md text-tertiary mb-xs">14</div>
            <div class="font-label-sm text-label-sm text-on-surface-variant m-0">4 High Priority Items</div>
        </a>
    </section>

    <!-- Middle Section: AI & Statistics -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-md mb-lg">
        <!-- AI Recommendations (Bento Panel) -->
        <div class="lg:col-span-4 glass-panel p-md rounded-xl flex flex-col">
            <div class="flex items-center gap-2 mb-md">
                <span class="material-symbols-outlined text-primary animate-pulse-subtle">auto_awesome</span>
                <h3 class="font-headline-sm text-headline-sm text-on-surface m-0">AI Recommendations</h3>
            </div>
            <div class="space-y-sm flex-1">
                <div class="bg-primary/10 border border-primary/20 p-sm rounded-lg hover:bg-primary/15 transition-colors cursor-pointer group">
                    <p class="font-body-md text-body-md text-on-surface mb-1">Optimize Rake #402 allocation for sector B-12</p>
                    <p class="font-label-sm text-label-sm text-primary group-hover:underline m-0">Potential Efficiency Gain: +12%</p>
                </div>
                <div class="bg-tertiary/10 border border-tertiary/20 p-sm rounded-lg hover:bg-tertiary/15 transition-colors cursor-pointer group mt-3">
                    <p class="font-body-md text-body-md text-on-surface mb-1">Preventive maintenance for Link-V2 Route</p>
                    <p class="font-label-sm text-label-sm text-tertiary group-hover:underline m-0">Predicted failure within 48h</p>
                </div>
                <div class="bg-surface-container-highest/50 border border-outline-variant/30 p-sm rounded-lg hover:bg-surface-container-highest transition-colors cursor-pointer mt-3">
                    <p class="font-body-md text-body-md text-on-surface mb-1">Re-route Freight F-92 due to congestion</p>
                    <p class="font-label-sm text-label-sm text-on-surface-variant m-0">Est. Delay Reduction: 22 mins</p>
                </div>
            </div>
            <a href="{{ route('analytics.index') }}" class="mt-md text-center font-label-md text-label-md text-primary hover:underline w-full py-2 block no-underline">View Full Strategic Analysis</a>
        </div>

        <!-- Operational Stats & Charts -->
        <div class="lg:col-span-8 glass-panel p-md rounded-xl flex flex-col">
            <div class="flex justify-between items-center mb-md">
                <h3 class="font-headline-sm text-headline-sm text-on-surface m-0">Live Operational Statistics</h3>
                <div class="flex gap-xs">
                    <span class="flex items-center gap-1 font-label-sm text-label-sm text-primary"><span class="h-2 w-2 rounded-full bg-primary"></span> Throughput</span>
                    <span class="flex items-center gap-1 font-label-sm text-label-sm text-secondary"><span class="h-2 w-2 rounded-full bg-secondary"></span> Efficiency</span>
                </div>
            </div>
            <!-- Mock Chart Visualization -->
            <div class="flex-1 min-h-[250px] w-full bg-surface-container-lowest rounded-lg border border-outline-variant/10 p-md relative flex items-end justify-between overflow-hidden">
                <!-- Background Grid -->
                <div class="absolute inset-0 grid grid-cols-6 border-b border-outline-variant/10">
                    <div class="border-r border-outline-variant/5"></div><div class="border-r border-outline-variant/5"></div>
                    <div class="border-r border-outline-variant/5"></div><div class="border-r border-outline-variant/5"></div>
                    <div class="border-r border-outline-variant/5"></div>
                </div>
                <!-- Chart Bars -->
                <div class="relative z-10 w-full h-full flex items-end gap-2 md:gap-4 px-2 hover:opacity-100 pb-2">
                    <div class="flex-1 bg-primary/40 h-[60%] rounded-t-sm hover:bg-primary transition-all group relative">
                        <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-surface px-2 py-1 rounded text-[10px] opacity-0 group-hover:opacity-100 transition-opacity">08:00</div>
                    </div>
                    <div class="flex-1 bg-secondary/40 h-[45%] rounded-t-sm hover:bg-secondary transition-all"></div>
                    <div class="flex-1 bg-primary/40 h-[85%] rounded-t-sm hover:bg-primary transition-all"></div>
                    <div class="flex-1 bg-secondary/40 h-[70%] rounded-t-sm hover:bg-secondary transition-all"></div>
                    <div class="flex-1 bg-primary/40 h-[55%] rounded-t-sm hover:bg-primary transition-all"></div>
                    <div class="flex-1 bg-secondary/40 h-[92%] rounded-t-sm hover:bg-secondary transition-all"></div>
                    <div class="flex-1 bg-primary/40 h-[40%] rounded-t-sm hover:bg-primary transition-all"></div>
                    <div class="flex-1 bg-secondary/40 h-[65%] rounded-t-sm hover:bg-secondary transition-all"></div>
                    <div class="flex-1 bg-primary/40 h-[78%] rounded-t-sm hover:bg-primary transition-all"></div>
                    <div class="flex-1 bg-secondary/40 h-[50%] rounded-t-sm hover:bg-secondary transition-all"></div>
                    <div class="flex-1 bg-primary/40 h-[88%] rounded-t-sm hover:bg-primary transition-all"></div>
                    <div class="flex-1 bg-secondary/40 h-[95%] rounded-t-sm hover:bg-secondary transition-all"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bottom Row: Heatmap & Timeline -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-md">
        <!-- Route Congestion Heatmap -->
        <div class="lg:col-span-7 glass-panel p-md rounded-xl relative">
            <div class="flex justify-between items-center mb-md">
                <h3 class="font-headline-sm text-headline-sm text-on-surface m-0">Network Congestion Heatmap</h3>
                <div class="flex items-center gap-xs">
                    <span class="text-label-sm text-on-surface-variant">Low</span>
                    <div class="w-24 h-2 rounded-full bg-gradient-to-r from-blue-500 via-yellow-500 to-red-500"></div>
                    <span class="text-label-sm text-on-surface-variant">High</span>
                </div>
            </div>
            <div class="w-full h-[300px] rounded-lg overflow-hidden relative border border-outline-variant/30" id="admin-heatmap-container">
                <div id="admin-heatmap" class="w-full h-full"></div>
            </div>
        </div>

        <!-- Recent Activities Timeline -->
        <div class="lg:col-span-5 glass-panel p-md rounded-xl flex flex-col">
            <div class="flex items-center justify-between mb-md">
                <h3 class="font-headline-sm text-headline-sm text-on-surface m-0">Real-time Events</h3>
                <span class="font-label-sm text-label-sm px-2 py-1 bg-surface-container-highest rounded text-on-surface-variant">Live Stream</span>
            </div>
            
            <div class="flex-1 overflow-y-auto custom-scrollbar space-y-md pr-2 timeline-container">
                <div class="flex gap-md border-l border-outline-variant/20 ml-2 pl-4 relative mb-4">
                    <div class="absolute -left-[5px] top-1 h-2 w-2 rounded-full bg-secondary"></div>
                    <div>
                        <p class="font-label-md text-label-md text-on-surface m-0">Rake #402 Allocated</p>
                        <p class="font-body-sm text-body-sm text-on-surface-variant m-0 mt-1">Sector B-12 Efficiency adjustment successful.</p>
                        <span class="font-label-sm text-label-sm text-outline mt-1 block">12:44:02 PM</span>
                    </div>
                </div>
                
                <div class="flex gap-md border-l border-outline-variant/20 ml-2 pl-4 relative mb-4">
                    <div class="absolute -left-[5px] top-1 h-2 w-2 rounded-full bg-error"></div>
                    <div>
                        <p class="font-label-md text-label-md text-error m-0">Critical Delay Detected</p>
                        <p class="font-body-sm text-body-sm text-on-surface-variant m-0 mt-1">Route Express-29 stalled at Station North-5.</p>
                        <span class="font-label-sm text-label-sm text-outline mt-1 block">12:41:18 PM</span>
                    </div>
                </div>
                
                <div class="flex gap-md border-l border-outline-variant/20 ml-2 pl-4 relative mb-4">
                    <div class="absolute -left-[5px] top-1 h-2 w-2 rounded-full bg-tertiary"></div>
                    <div>
                        <p class="font-label-md text-label-md text-tertiary m-0">Maint. Ticket Raised</p>
                        <p class="font-body-sm text-body-sm text-on-surface-variant m-0 mt-1">Brake wear detected on Engine GT-52.</p>
                        <span class="font-label-sm text-label-sm text-outline mt-1 block">12:38:55 PM</span>
                    </div>
                </div>
                
                <div class="flex gap-md border-l border-outline-variant/20 ml-2 pl-4 relative opacity-60">
                    <div class="absolute -left-[5px] top-1 h-2 w-2 rounded-full bg-on-surface-variant"></div>
                    <div>
                        <p class="font-label-md text-label-md text-on-surface m-0">System Backup</p>
                        <p class="font-body-sm text-body-sm text-on-surface-variant m-0 mt-1">Routine log archive completed for Nodes 1-4.</p>
                        <span class="font-label-sm text-label-sm text-outline mt-1 block">12:30:00 PM</span>
                    </div>
                </div>
            </div>
            
            <a href="{{ route('admin.audit-logs') }}" class="mt-md font-label-md text-label-md text-primary flex items-center justify-center gap-1 hover:underline no-underline transition-colors mt-auto pt-2">
                View Audit Logs <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            </a>
        </div>
    </section>

    @push('scripts')
    <script>
        // Mock Live Stream effect
        document.addEventListener('DOMContentLoaded', function() {
            const timeline = document.querySelector('.timeline-container');
            if(timeline) {
                setInterval(() => {
                    const items = timeline.querySelectorAll('.flex.gap-md');
                    if (items.length > 5 && items[items.length - 1]) {
                        items[items.length - 1].remove();
                    }
                }, 10000);
            }

            // Initialize Admin Heatmap
            if (typeof L !== 'undefined' && document.getElementById('admin-heatmap')) {
                const map = L.map('admin-heatmap', {
                    zoomControl: false,
                    attributionControl: false
                }).setView([20.5937, 78.9629], 4);

                const getTileUrl = (theme) => {
                    return theme === 'light' 
                        ? 'https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png'
                        : 'https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png';
                };

                const currentTheme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
                const tileLayer = L.tileLayer(getTileUrl(currentTheme), {
                    maxZoom: 19
                }).addTo(map);

                // Listen for theme changes to swap tiles
                window.addEventListener('theme-changed', (e) => {
                    tileLayer.setUrl(getTileUrl(e.detail.theme));
                });

                // Add heatmap overlay (simulated with large semi-transparent circles)
                L.circle([28.6139, 77.2090], {radius: 500000, color: 'red', fillOpacity: 0.1, stroke: false}).addTo(map);
                L.circle([19.0760, 72.8777], {radius: 400000, color: 'orange', fillOpacity: 0.1, stroke: false}).addTo(map);
                L.circle([13.0827, 80.2707], {radius: 300000, color: 'blue', fillOpacity: 0.1, stroke: false}).addTo(map);

                setTimeout(() => map.invalidateSize(), 500);
            }
        });
    </script>
    @endpush
</x-app-layout>
