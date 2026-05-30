<x-app-layout>
    <div class="mb-lg">
        <div class="flex flex-col md:flex-row justify-between items-md-center gap-4">
            <div>
                <h2 class="font-headline-lg text-headline-lg text-on-surface m-0">System Notifications</h2>
                <p class="font-body-md text-body-md text-on-surface-variant m-0 mt-1">Real-time alerts, system announcements, and operational warnings.</p>
            </div>
            <button class="bg-surface-container-high border border-outline-variant/30 px-4 py-2 rounded-lg font-label-md text-label-md text-on-surface flex items-center gap-2 hover:bg-surface-container-highest transition-colors">
                <span class="material-symbols-outlined text-[20px]">done_all</span> Mark All Read
            </button>
        </div>
    </div>

    <div class="space-y-md">
        <!-- Critical Notification -->
        <div class="glass-panel p-md rounded-xl border-l-4 border-error relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-32 h-32 bg-error/5 -mr-16 -mt-16 rounded-full blur-3xl group-hover:bg-error/10 transition-all"></div>
            <div class="flex items-start gap-md relative z-10">
                <div class="bg-error/10 text-error p-sm rounded-lg">
                    <span class="material-symbols-outlined text-[28px]">report</span>
                </div>
                <div class="flex-1">
                    <div class="flex justify-between items-center mb-xs">
                        <h4 class="font-headline-sm text-[18px] text-error m-0">Critical Route Delay: Northern Corridor</h4>
                        <span class="font-label-sm text-label-sm text-on-surface-variant">10 mins ago</span>
                    </div>
                    <p class="font-body-md text-body-md text-on-surface-variant m-0">Weather anomaly detected on Route 42. Suggesting immediate reroute for Train RK-105 to avoid 3 hour delay.</p>
                    <div class="mt-md flex gap-xs">
                        <button class="bg-error text-on-error border-0 px-3 py-1.5 rounded font-label-md text-label-md hover:brightness-110 transition-all cursor-pointer">Take Action</button>
                        <button class="bg-transparent border border-outline-variant/30 text-on-surface px-3 py-1.5 rounded font-label-md text-label-md hover:bg-surface-container-highest transition-all cursor-pointer">Dismiss</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Notification -->
        <div class="glass-panel p-md rounded-xl border-l-4 border-secondary relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-32 h-32 bg-secondary/5 -mr-16 -mt-16 rounded-full blur-3xl group-hover:bg-secondary/10 transition-all"></div>
            <div class="flex items-start gap-md relative z-10">
                <div class="bg-secondary/10 text-secondary p-sm rounded-lg">
                    <span class="material-symbols-outlined text-[28px]">info</span>
                </div>
                <div class="flex-1">
                    <div class="flex justify-between items-center mb-xs">
                        <h4 class="font-headline-sm text-[18px] text-on-surface m-0">System Update Complete</h4>
                        <span class="font-label-sm text-label-sm text-on-surface-variant">2 hours ago</span>
                    </div>
                    <p class="font-body-md text-body-md text-on-surface-variant m-0">RailPulse AI v2.4 has been successfully deployed. Network stabilization is nominal.</p>
                </div>
            </div>
        </div>

        <!-- Maintenance Notification -->
        <div class="glass-panel p-md rounded-xl border-l-4 border-tertiary relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-32 h-32 bg-tertiary/5 -mr-16 -mt-16 rounded-full blur-3xl group-hover:bg-tertiary/10 transition-all"></div>
            <div class="flex items-start gap-md relative z-10">
                <div class="bg-tertiary/10 text-tertiary p-sm rounded-lg">
                    <span class="material-symbols-outlined text-[28px]">build</span>
                </div>
                <div class="flex-1">
                    <div class="flex justify-between items-center mb-xs">
                        <h4 class="font-headline-sm text-[18px] text-on-surface m-0">Rake Maintenance Due</h4>
                        <span class="font-label-sm text-label-sm text-on-surface-variant">5 hours ago</span>
                    </div>
                    <p class="font-body-md text-body-md text-on-surface-variant m-0">Rake #RK-009 has exceeded 5000km since last service. Preventive inspection recommended.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
