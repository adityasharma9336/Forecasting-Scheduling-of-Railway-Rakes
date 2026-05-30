<x-app-layout>
    <!-- Header Info -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-lg gap-md mt-4">
        <div>
            <h1 class="font-headline-lg text-headline-lg text-primary-fixed-dim m-0">Forecasting Module</h1>
            <p class="text-on-surface-variant font-body-md m-0 mt-1">AI-powered predictive analytics for network-wide demand and resource management.</p>
        </div>
        <div class="flex gap-sm">
            <div class="flex items-center gap-xs bg-surface-container-high px-md py-xs rounded-full border border-outline-variant">
                <span class="w-2 h-2 rounded-full bg-secondary"></span>
                <span class="text-label-sm text-secondary">MODEL STABILITY: 98.4%</span>
            </div>
            <div class="flex items-center gap-xs bg-surface-container-high px-md py-xs rounded-full border border-outline-variant">
                <span class="material-symbols-outlined text-label-md">refresh</span>
                <span class="text-label-sm">SYNC: 2M AGO</span>
            </div>
        </div>
    </div>

    <!-- Bento Grid Layout -->
    <div class="grid grid-cols-12 gap-lg pb-10">
        <!-- AI Demand Prediction (Large Multi-line Chart) -->
        <div class="col-span-12 lg:col-span-8 glass-panel rounded-xl p-lg overflow-hidden relative">
            <div class="flex justify-between items-center mb-lg">
                <h3 class="font-headline-sm text-headline-sm flex items-center gap-sm m-0">
                    <span class="material-symbols-outlined text-primary">auto_graph</span>
                    AI Demand Prediction
                </h3>
                <div class="flex gap-xs">
                    <span class="px-sm py-xs bg-primary/10 text-primary text-label-sm rounded border border-primary/20">7-DAY FORECAST</span>
                    <span class="px-sm py-xs bg-surface-container-highest text-on-surface-variant text-label-sm rounded border border-outline-variant/30">METRO ZONES</span>
                </div>
            </div>
            <div class="h-[320px] w-full flex items-end justify-between gap-base relative">
                <!-- Simple CSS Visualization of a Chart -->
                <div class="absolute inset-0 flex items-end">
                    <svg class="w-full h-full" viewBox="0 0 1000 300">
                        <!-- Actual Demand Path -->
                        <path class="opacity-40" d="M0,250 Q100,220 200,260 T400,180 T600,220 T800,140 T1000,190" fill="none" stroke="#adc6ff" stroke-width="2"></path>
                        <!-- Predicted Demand Path -->
                        <path class="chart-glow" d="M0,255 Q110,215 210,255 T410,175 T610,215 T810,135 T1010,185" fill="none" stroke="#4cd7f6" stroke-dasharray="8 4" stroke-width="3"></path>
                        <!-- Glow areas -->
                        <circle class="animate-ping" cx="400" cy="180" fill="#4cd7f6" r="4"></circle>
                    </svg>
                </div>
                <!-- Axis Labels -->
                <div class="absolute bottom-0 left-0 w-full flex justify-between text-label-sm text-outline px-sm pb-base border-t border-outline-variant/20 pt-xs">
                    <span>MON</span><span>TUE</span><span>WED</span><span>THU</span><span>FRI</span><span>SAT</span><span>SUN</span>
                </div>
            </div>
            <div class="mt-lg flex gap-lg">
                <div class="flex items-center gap-sm">
                    <span class="w-3 h-3 bg-primary/40 border border-primary rounded-full"></span>
                    <span class="text-label-sm text-on-surface-variant uppercase">Actual Traffic</span>
                </div>
                <div class="flex items-center gap-sm">
                    <span class="w-3 h-3 border border-secondary border-dashed rounded-full"></span>
                    <span class="text-label-sm text-on-surface-variant uppercase">AI Prediction</span>
                </div>
            </div>
        </div>

        <!-- Seasonal Forecasting (Heatmap/Calendar) -->
        <div class="col-span-12 lg:col-span-4 glass-panel rounded-xl p-lg">
            <h3 class="font-headline-sm text-headline-sm mb-lg flex items-center gap-sm m-0">
                <span class="material-symbols-outlined text-tertiary">calendar_view_month</span>
                Seasonal Trends
            </h3>
            <div class="grid grid-cols-7 gap-xs" id="seasonal-heatmap">
                <!-- Javascript will inject the calendar -->
            </div>
            <div class="mt-md flex justify-between text-label-sm text-on-surface-variant">
                <span>Low Demand</span>
                <div class="flex gap-1 h-3 mt-1">
                    <div class="w-3 h-full bg-surface-container-highest"></div>
                    <div class="w-3 h-full bg-tertiary-container/30"></div>
                    <div class="w-3 h-full bg-tertiary-container/60"></div>
                    <div class="w-3 h-full bg-tertiary-container"></div>
                </div>
                <span>High Peak</span>
            </div>
            <div class="mt-lg p-md bg-tertiary/10 rounded-lg border border-tertiary/20">
                <p class="text-label-sm text-tertiary font-bold mb-xs">SYSTEM ALERT</p>
                <p class="text-body-sm text-on-surface m-0">Expected 15% surge in traffic on the 24th due to local festival logistics.</p>
            </div>
        </div>

        <!-- Resource Optimization Insights (Table) -->
        <div class="col-span-12 lg:col-span-7 glass-panel rounded-xl overflow-hidden">
            <div class="p-lg border-b border-outline-variant/20 flex justify-between items-center">
                <h3 class="font-headline-sm text-headline-sm flex items-center gap-sm m-0">
                    <span class="material-symbols-outlined text-secondary">dynamic_form</span>
                    Rake Optimization Insights
                </h3>
                <button class="bg-transparent border-0 text-label-md text-primary font-bold hover:underline cursor-pointer">RUN SIMULATION</button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left m-0 border-collapse">
                    <thead class="bg-surface-container-high">
                        <tr>
                            <th class="px-lg py-md text-label-md text-outline uppercase tracking-wider">Asset ID</th>
                            <th class="px-lg py-md text-label-md text-outline uppercase tracking-wider">Current Location</th>
                            <th class="px-lg py-md text-label-md text-outline uppercase tracking-wider">Suggested Move</th>
                            <th class="px-lg py-md text-label-md text-outline uppercase tracking-wider">Impact Score</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/20">
                        <tr class="hover:bg-surface-container-highest/50 transition-colors">
                            <td class="px-lg py-md font-label-md text-secondary">RK-2041</td>
                            <td class="px-lg py-md text-body-sm">Terminal Alpha</td>
                            <td class="px-lg py-md">
                                <div class="flex items-center gap-xs text-primary">
                                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                    <span class="text-body-sm">North Hub</span>
                                </div>
                            </td>
                            <td class="px-lg py-md">
                                <div class="flex items-center gap-sm">
                                    <div class="w-16 h-1.5 bg-surface-container-highest rounded-full overflow-hidden">
                                        <div class="w-[85%] h-full bg-primary shadow-[0_0_8px_rgba(173,198,255,0.6)]"></div>
                                    </div>
                                    <span class="text-label-sm text-primary">+12%</span>
                                </div>
                            </td>
                        </tr>
                        <tr class="hover:bg-surface-container-highest/50 transition-colors">
                            <td class="px-lg py-md font-label-md text-secondary">RK-5829</td>
                            <td class="px-lg py-md text-body-sm">Central Depot</td>
                            <td class="px-lg py-md">
                                <div class="flex items-center gap-xs text-primary">
                                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                    <span class="text-body-sm">West Port</span>
                                </div>
                            </td>
                            <td class="px-lg py-md">
                                <div class="flex items-center gap-sm">
                                    <div class="w-16 h-1.5 bg-surface-container-highest rounded-full overflow-hidden">
                                        <div class="w-[62%] h-full bg-primary shadow-[0_0_8px_rgba(173,198,255,0.6)]"></div>
                                    </div>
                                    <span class="text-label-sm text-primary">+8.4%</span>
                                </div>
                            </td>
                        </tr>
                        <tr class="hover:bg-surface-container-highest/50 transition-colors">
                            <td class="px-lg py-md font-label-md text-secondary">RK-1102</td>
                            <td class="px-lg py-md text-body-sm">East Junction</td>
                            <td class="px-lg py-md">
                                <div class="flex items-center gap-xs text-on-surface-variant">
                                    <span class="material-symbols-outlined text-[16px]">lock</span>
                                    <span class="text-body-sm">No Change</span>
                                </div>
                            </td>
                            <td class="px-lg py-md">
                                <div class="flex items-center gap-sm">
                                    <div class="w-16 h-1.5 bg-surface-container-highest rounded-full overflow-hidden">
                                        <div class="w-[5%] h-full bg-outline"></div>
                                    </div>
                                    <span class="text-label-sm text-outline">Optimum</span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Delay Prediction Analytics (Bar Chart) -->
        <div class="col-span-12 lg:col-span-5 glass-panel rounded-xl p-lg">
            <h3 class="font-headline-sm text-headline-sm mb-lg flex items-center gap-sm m-0">
                <span class="material-symbols-outlined text-error">warning</span>
                Delay Risk Factors
            </h3>
            <div class="space-y-md">
                <div class="group">
                    <div class="flex justify-between text-label-md mb-xs">
                        <span class="text-on-surface">WEATHER INTERFERENCE</span>
                        <span class="text-error font-bold">HIGH RISK</span>
                    </div>
                    <div class="h-8 w-full bg-surface-container-highest rounded-lg overflow-hidden border border-outline-variant/20">
                        <div class="h-full bg-error/40 border-r-4 border-error" style="width: 78%"></div>
                    </div>
                </div>
                <div class="group">
                    <div class="flex justify-between text-label-md mb-xs">
                        <span class="text-on-surface">TRACK CONGESTION</span>
                        <span class="text-tertiary font-bold">MODERATE</span>
                    </div>
                    <div class="h-8 w-full bg-surface-container-highest rounded-lg overflow-hidden border border-outline-variant/20">
                        <div class="h-full bg-tertiary/40 border-r-4 border-tertiary" style="width: 45%"></div>
                    </div>
                </div>
                <div class="group">
                    <div class="flex justify-between text-label-md mb-xs">
                        <span class="text-on-surface">CREW AVAILABILITY</span>
                        <span class="text-secondary font-bold">LOW RISK</span>
                    </div>
                    <div class="h-8 w-full bg-surface-container-highest rounded-lg overflow-hidden border border-outline-variant/20">
                        <div class="h-full bg-secondary/40 border-r-4 border-secondary" style="width: 22%"></div>
                    </div>
                </div>
                <div class="group">
                    <div class="flex justify-between text-label-md mb-xs">
                        <span class="text-on-surface">SIGNALING NETWORK</span>
                        <span class="text-secondary font-bold">LOW RISK</span>
                    </div>
                    <div class="h-8 w-full bg-surface-container-highest rounded-lg overflow-hidden border border-outline-variant/20">
                        <div class="h-full bg-secondary/40 border-r-4 border-secondary" style="width: 14%"></div>
                    </div>
                </div>
            </div>
            <div class="mt-lg pt-lg border-t border-outline-variant/20 text-center">
                <p class="text-body-sm text-on-surface-variant italic m-0">"Estimated network-wide impact of delay propagation: 42 minutes."</p>
            </div>
        </div>

        <!-- Predictive Maintenance Indicators (Gauges) -->
        <div class="col-span-12 glass-panel rounded-xl p-lg">
            <h3 class="font-headline-sm text-headline-sm mb-lg flex items-center gap-sm m-0">
                <span class="material-symbols-outlined text-primary">build</span>
                Predictive Maintenance Health Scores
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-lg">
                <div class="flex flex-col items-center p-md bg-surface-container-low rounded-xl border border-outline-variant/20">
                    <div class="relative w-24 h-24 mb-md">
                        <svg class="w-full h-full transform -rotate-90">
                            <circle class="text-surface-container-highest" cx="48" cy="48" fill="transparent" r="40" stroke="currentColor" stroke-width="8"></circle>
                            <circle class="text-secondary chart-glow" cx="48" cy="48" fill="transparent" r="40" stroke="currentColor" stroke-dasharray="251.2" stroke-dashoffset="25.1" stroke-width="8"></circle>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center font-headline-sm text-secondary">90%</div>
                    </div>
                    <p class="font-label-md text-outline uppercase tracking-wider m-0">Traction Units</p>
                    <p class="text-label-sm text-secondary m-0 mt-xs">OPTIMAL</p>
                </div>
                <div class="flex flex-col items-center p-md bg-surface-container-low rounded-xl border border-outline-variant/20">
                    <div class="relative w-24 h-24 mb-md">
                        <svg class="w-full h-full transform -rotate-90">
                            <circle class="text-surface-container-highest" cx="48" cy="48" fill="transparent" r="40" stroke="currentColor" stroke-width="8"></circle>
                            <circle class="text-primary chart-glow" cx="48" cy="48" fill="transparent" r="40" stroke="currentColor" stroke-dasharray="251.2" stroke-dashoffset="87.9" stroke-width="8"></circle>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center font-headline-sm text-primary">65%</div>
                    </div>
                    <p class="font-label-md text-outline uppercase tracking-wider m-0">Braking Systems</p>
                    <p class="text-label-sm text-primary m-0 mt-xs">MONITORING</p>
                </div>
                <div class="flex flex-col items-center p-md bg-surface-container-low rounded-xl border border-outline-variant/20">
                    <div class="relative w-24 h-24 mb-md">
                        <svg class="w-full h-full transform -rotate-90">
                            <circle class="text-surface-container-highest" cx="48" cy="48" fill="transparent" r="40" stroke="currentColor" stroke-width="8"></circle>
                            <circle class="text-tertiary chart-glow" cx="48" cy="48" fill="transparent" r="40" stroke="currentColor" stroke-dasharray="251.2" stroke-dashoffset="150.7" stroke-width="8"></circle>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center font-headline-sm text-tertiary">40%</div>
                    </div>
                    <p class="font-label-md text-outline uppercase tracking-wider m-0">HVAC Assets</p>
                    <p class="text-label-sm text-tertiary m-0 mt-xs">MAINTENANCE DUE</p>
                </div>
                <div class="flex flex-col items-center p-md bg-surface-container-low rounded-xl border border-outline-variant/20">
                    <div class="relative w-24 h-24 mb-md">
                        <svg class="w-full h-full transform -rotate-90">
                            <circle class="text-surface-container-highest" cx="48" cy="48" fill="transparent" r="40" stroke="currentColor" stroke-width="8"></circle>
                            <circle class="text-secondary chart-glow" cx="48" cy="48" fill="transparent" r="40" stroke="currentColor" stroke-dasharray="251.2" stroke-dashoffset="20" stroke-width="8"></circle>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center font-headline-sm text-secondary">92%</div>
                    </div>
                    <p class="font-label-md text-outline uppercase tracking-wider m-0">Coupling Gears</p>
                    <p class="text-label-sm text-secondary m-0 mt-xs">OPTIMAL</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Contextual FAB -->
    <button class="fixed bottom-lg right-lg w-14 h-14 rounded-full bg-primary text-on-primary shadow-[0_0_20px_rgba(173,198,255,0.4)] flex items-center border-0 justify-center hover:scale-110 active:scale-95 transition-transform group cursor-pointer z-50">
        <span class="material-symbols-outlined font-bold">bolt</span>
        <span class="absolute right-full mr-md px-md py-xs bg-surface-container-high text-label-md rounded border border-outline-variant opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none text-white">
            Force Network Sync
        </span>
    </button>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Document.write replacement for Seasonal Heatmap in Blade
            const heatmapContainer = document.getElementById('seasonal-heatmap');
            if(heatmapContainer) {
                let html = '';
                for(let i=1; i<=31; i++) {
                    const intensity = Math.floor(Math.random() * 4);
                    const colors = ['bg-surface-container-highest', 'bg-tertiary-container/30', 'bg-tertiary-container/60', 'bg-tertiary-container'];
                    html += `<div class="aspect-square rounded ${colors[intensity]} flex items-center justify-center text-label-sm border border-outline-variant/10 hover:border-tertiary transition-colors cursor-help" title="Demand Level: ${intensity}">${i}</div>`;
                }
                heatmapContainer.innerHTML = html;
            }

            // Simple animation logic for chart data (visual fluff)
            const pingEffect = document.querySelector('.animate-ping');
            if(pingEffect) {
                setInterval(() => {
                    pingEffect.style.opacity = pingEffect.style.opacity === '0' ? '1' : '0';
                }, 1000);
            }
        });
    </script>
    @endpush
</x-app-layout>
