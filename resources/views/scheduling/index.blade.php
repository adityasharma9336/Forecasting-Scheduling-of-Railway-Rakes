<x-app-layout>
<div class="-mx-container-margin -my-lg min-h-[calc(100vh-64px)] flex flex-col bg-surface">
    <!-- Header Actions -->
    <div class="px-container-margin py-md flex flex-wrap items-center justify-between bg-surface-container-lowest/50 border-b border-outline-variant/10 gap-sm">
        <div class="flex items-center gap-md">
            <h1 class="font-headline-md text-headline-md text-on-surface m-0">Platform Scheduling</h1>
            <div class="flex items-center bg-surface-container-low rounded-full px-xs py-1 border border-outline-variant/30">
                <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse mr-xs"></span>
                <span class="font-label-sm text-label-sm text-on-surface-variant m-0">REAL-TIME SYNC ACTIVE</span>
            </div>
        </div>
        <div class="flex items-center gap-sm">
            <button onclick="document.getElementById('createModal').showModal()" class="flex items-center gap-xs px-md py-xs bg-primary text-on-primary border-0 rounded-lg font-label-md cursor-pointer hover:brightness-110 active:scale-95 transition-all shadow-lg">
                <span class="material-symbols-outlined text-[18px]">add</span>
                New Schedule
            </button>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex overflow-hidden">
        
        <!-- Schedule Table -->
        <div class="flex-1 overflow-auto custom-scrollbar p-container-margin">
            @if($schedules->isEmpty())
                <div class="flex flex-col items-center justify-center py-20 text-center">
                    <span class="material-symbols-outlined text-[64px] text-outline mb-md">calendar_month</span>
                    <h2 class="font-headline-sm text-on-surface-variant mb-xs">No Schedules Yet</h2>
                    <p class="font-body-sm text-outline mb-md">Click "New Schedule" to create your first AI-optimized schedule.</p>
                    <button onclick="document.getElementById('createModal').showModal()" class="flex items-center gap-xs px-md py-sm bg-primary text-on-primary border-0 rounded-lg font-label-md cursor-pointer hover:brightness-110 active:scale-95 transition-all shadow-lg">
                        <span class="material-symbols-outlined text-[18px]">add</span>
                        Create Schedule
                    </button>
                </div>
            @else
                <div class="overflow-x-auto rounded-xl border border-outline-variant/20">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-surface-container-high/60 border-b border-outline-variant/30">
                                <th class="text-left px-md py-sm font-label-md text-on-surface-variant uppercase tracking-widest text-[11px]">Train</th>
                                <th class="text-left px-md py-sm font-label-md text-on-surface-variant uppercase tracking-widest text-[11px]">Rake</th>
                                <th class="text-left px-md py-sm font-label-md text-on-surface-variant uppercase tracking-widest text-[11px]">Route</th>
                                <th class="text-left px-md py-sm font-label-md text-on-surface-variant uppercase tracking-widest text-[11px]">Departure</th>
                                <th class="text-left px-md py-sm font-label-md text-on-surface-variant uppercase tracking-widest text-[11px]">Arrival</th>
                                <th class="text-center px-md py-sm font-label-md text-on-surface-variant uppercase tracking-widest text-[11px]">AI Score</th>
                                <th class="text-center px-md py-sm font-label-md text-on-surface-variant uppercase tracking-widest text-[11px]">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($schedules as $schedule)
                            <tr class="border-b border-outline-variant/10 hover:bg-surface-container-lowest/50 transition-colors group">
                                <td class="px-md py-sm">
                                    <div class="flex items-center gap-sm">
                                        <div class="w-8 h-8 rounded-lg bg-primary/15 flex items-center justify-center">
                                            <span class="material-symbols-outlined text-primary text-[18px]">train</span>
                                        </div>
                                        <div>
                                            <p class="font-label-md text-on-surface m-0">{{ $schedule->train->train_number ?? 'N/A' }}</p>
                                            <p class="text-[10px] text-on-surface-variant m-0">{{ $schedule->train->driver_name ?? '' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-md py-sm">
                                    <span class="font-label-md text-on-surface">{{ $schedule->rake->rake_number ?? 'N/A' }}</span>
                                    @if($schedule->rake)
                                        <span class="ml-xs text-[9px] px-xs py-0.5 rounded-full border
                                            {{ $schedule->rake->maintenance_status === 'good' ? 'bg-green-500/10 text-green-400 border-green-500/20' : '' }}
                                            {{ $schedule->rake->maintenance_status === 'warning' ? 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20' : '' }}
                                            {{ $schedule->rake->maintenance_status === 'critical' ? 'bg-red-500/10 text-red-400 border-red-500/20' : '' }}
                                        ">{{ ucfirst($schedule->rake->maintenance_status ?? '') }}</span>
                                    @endif
                                </td>
                                <td class="px-md py-sm">
                                    @if($schedule->route)
                                        <p class="font-label-md text-on-surface m-0">{{ $schedule->route->originStation->name ?? '?' }} → {{ $schedule->route->destinationStation->name ?? '?' }}</p>
                                        <p class="text-[10px] text-on-surface-variant m-0">{{ $schedule->route->distance ?? '?' }} km</p>
                                    @else
                                        <span class="text-outline">N/A</span>
                                    @endif
                                </td>
                                <td class="px-md py-sm">
                                    <p class="font-label-md text-on-surface m-0">{{ \Carbon\Carbon::parse($schedule->departure_time)->format('d M Y') }}</p>
                                    <p class="text-[11px] text-secondary m-0">{{ \Carbon\Carbon::parse($schedule->departure_time)->format('H:i') }}</p>
                                </td>
                                <td class="px-md py-sm">
                                    <p class="font-label-md text-on-surface m-0">{{ \Carbon\Carbon::parse($schedule->arrival_time)->format('d M Y') }}</p>
                                    <p class="text-[11px] text-on-surface-variant m-0">{{ \Carbon\Carbon::parse($schedule->arrival_time)->format('H:i') }}</p>
                                </td>
                                <td class="px-md py-sm text-center">
                                    @php $score = $schedule->efficiency_score; @endphp
                                    <div class="inline-flex items-center gap-xs px-sm py-xs rounded-full border text-[11px] font-bold
                                        {{ $score >= 75 ? 'bg-green-500/10 text-green-400 border-green-500/20' : '' }}
                                        {{ $score >= 50 && $score < 75 ? 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20' : '' }}
                                        {{ $score < 50 ? 'bg-red-500/10 text-red-400 border-red-500/20' : '' }}
                                    ">
                                        <span class="material-symbols-outlined text-[14px]">{{ $score >= 75 ? 'check_circle' : ($score >= 50 ? 'info' : 'warning') }}</span>
                                        {{ number_format($score, 1) }}%
                                    </div>
                                </td>
                                <td class="px-md py-sm text-center">
                                    <div class="flex items-center justify-center gap-xs opacity-60 group-hover:opacity-100 transition-opacity">
                                        <!-- Edit / Reschedule Button -->
                                        <button 
                                            onclick="openEditModal({{ $schedule->id }}, {{ $schedule->train_id }}, '{{ \Carbon\Carbon::parse($schedule->departure_time)->format('Y-m-d\TH:i') }}')"
                                            class="p-xs bg-transparent border border-outline-variant/30 rounded-lg text-secondary hover:bg-secondary/10 cursor-pointer transition-colors"
                                            title="Reschedule"
                                        >
                                            <span class="material-symbols-outlined text-[18px]">edit_calendar</span>
                                        </button>
                                        <!-- Delete Button -->
                                        <form method="POST" action="{{ route('scheduling.destroy', $schedule) }}" class="m-0 inline" onsubmit="return confirm('Are you sure you want to delete this schedule? The rake will be released.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-xs bg-transparent border border-outline-variant/30 rounded-lg text-error hover:bg-error/10 cursor-pointer transition-colors" title="Delete">
                                                <span class="material-symbols-outlined text-[18px]">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-md">
                    {{ $schedules->links() }}
                </div>
            @endif
        </div>

        <!-- Right Sidebar: Quick Stats -->
        <div class="w-80 border-l border-outline-variant/20 bg-surface-container flex flex-col overflow-y-auto custom-scrollbar flex-shrink-0 hidden lg:flex">
            <!-- Schedule Stats -->
            <section class="p-md border-b border-outline-variant/10">
                <h2 class="font-label-md text-on-surface uppercase tracking-widest flex items-center gap-xs mb-md m-0">
                    <span class="material-symbols-outlined text-secondary text-[18px]">monitoring</span>
                    Overview
                </h2>
                <div class="grid grid-cols-2 gap-sm">
                    <div class="bg-surface-container-lowest/50 rounded-xl p-sm text-center border border-outline-variant/10">
                        <p class="text-headline-sm font-bold text-primary m-0">{{ $schedules->total() }}</p>
                        <p class="text-[10px] text-on-surface-variant m-0 mt-xs">Total Schedules</p>
                    </div>
                    <div class="bg-surface-container-lowest/50 rounded-xl p-sm text-center border border-outline-variant/10">
                        <p class="text-headline-sm font-bold text-secondary m-0">{{ $trains->count() }}</p>
                        <p class="text-[10px] text-on-surface-variant m-0 mt-xs">Available Trains</p>
                    </div>
                </div>
            </section>

            <!-- AI Suggestions -->
            <section class="p-md border-b border-outline-variant/10">
                <h2 class="font-label-md text-on-surface uppercase tracking-widest flex items-center gap-xs mb-md m-0">
                    <span class="material-symbols-outlined text-secondary text-[18px]">auto_fix_high</span>
                    AI Suggestions
                </h2>
                <div class="space-y-sm">
                    <div class="glass-panel rounded-xl p-sm border border-secondary/20 hover:border-secondary/50 cursor-pointer transition-all bg-surface/30">
                        <div class="flex justify-between items-center mb-xs">
                            <span class="text-[11px] font-bold text-secondary m-0">Optimize Fleet</span>
                            <span class="text-[10px] text-on-surface-variant m-0">Efficiency +12%</span>
                        </div>
                        <p class="text-[11px] text-on-surface-variant mb-0 m-0 leading-tight">Re-allocate underutilized rakes to high-demand routes for better turnover.</p>
                    </div>
                    <div class="glass-panel rounded-xl p-sm border border-outline-variant/20 hover:border-primary/50 cursor-pointer transition-all bg-surface/30">
                        <div class="flex justify-between items-center mb-xs">
                            <span class="text-[11px] font-bold text-primary m-0">Preventive Alert</span>
                            <span class="text-[10px] text-on-surface-variant m-0">Risk Medium</span>
                        </div>
                        <p class="text-[11px] text-on-surface-variant m-0 leading-tight">Schedule maintenance for rakes nearing critical failure threshold.</p>
                    </div>
                </div>
            </section>

            <!-- Quick Actions -->
            <section class="p-md flex-1">
                <h2 class="font-label-md text-on-surface uppercase tracking-widest flex items-center gap-xs mb-md m-0">
                    <span class="material-symbols-outlined text-outline text-[18px]">bolt</span>
                    Quick Actions
                </h2>
                <div class="space-y-xs">
                    <button onclick="document.getElementById('createModal').showModal()" class="w-full p-sm bg-surface-container rounded-lg border border-outline-variant/20 flex items-center gap-sm hover:bg-surface-container-high transition-colors cursor-pointer text-left">
                        <div class="w-8 h-8 rounded bg-primary/20 flex items-center justify-center"><span class="material-symbols-outlined text-primary text-[18px]">add_circle</span></div>
                        <div>
                            <p class="text-[11px] font-bold text-on-surface m-0">New Schedule</p>
                            <p class="text-[9px] text-on-surface-variant m-0">AI-optimized allocation</p>
                        </div>
                    </button>
                    <a href="{{ route('rakes.index') }}" class="w-full p-sm bg-surface-container rounded-lg border border-outline-variant/20 flex items-center gap-sm hover:bg-surface-container-high transition-colors cursor-pointer no-underline">
                        <div class="w-8 h-8 rounded bg-secondary/20 flex items-center justify-center"><span class="material-symbols-outlined text-secondary text-[18px]">train</span></div>
                        <div>
                            <p class="text-[11px] font-bold text-on-surface m-0">Manage Rakes</p>
                            <p class="text-[9px] text-on-surface-variant m-0">View fleet status</p>
                        </div>
                    </a>
                </div>
            </section>
        </div>
    </div>
</div>

<!-- ============================================ -->
<!-- CREATE MODAL: New Schedule -->
<!-- ============================================ -->
<dialog id="createModal" class="bg-surface-container-high border border-outline-variant/30 rounded-2xl shadow-2xl p-0 w-full max-w-md m-auto backdrop:bg-black/60 backdrop:backdrop-blur-sm text-on-surface">
    <div class="px-md py-4 border-b border-outline-variant/20 flex justify-between items-center">
        <h3 class="font-headline-sm m-0 flex items-center gap-xs">
            <span class="material-symbols-outlined text-primary">add_circle</span>
            New Schedule
        </h3>
        <button type="button" onclick="document.getElementById('createModal').close()" class="bg-transparent border-0 text-on-surface-variant hover:text-on-surface cursor-pointer p-0"><span class="material-symbols-outlined">close</span></button>
    </div>
    <form method="POST" action="{{ route('scheduling.store') }}" class="p-md space-y-4">
        @csrf
        <div>
            <label class="block font-label-md mb-2 text-on-surface-variant">Select Train</label>
            <select name="train_id" required class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg py-2.5 px-3 text-on-surface outline-none focus:border-primary transition-colors">
                <option value="">— Choose a train —</option>
                @foreach($trains as $train)
                    <option value="{{ $train->id }}">
                        {{ $train->train_number }}
                        @if($train->route && $train->route->originStation && $train->route->destinationStation)
                            ({{ $train->route->originStation->name }} → {{ $train->route->destinationStation->name }})
                        @endif
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block font-label-md mb-2 text-on-surface-variant">Departure Date & Time</label>
            <input type="datetime-local" name="departure_time" required class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg py-2.5 px-3 text-on-surface outline-none focus:border-primary transition-colors">
        </div>
        <div class="bg-surface-container-lowest/50 rounded-lg p-sm border border-outline-variant/10">
            <div class="flex items-center gap-xs text-[11px] text-on-surface-variant">
                <span class="material-symbols-outlined text-secondary text-[16px]">auto_awesome</span>
                <span>RailPulse AI will automatically allocate the best available rake based on maintenance status, failure probability, and location.</span>
            </div>
        </div>
        <div class="flex justify-end gap-3 pt-2">
            <button type="button" onclick="document.getElementById('createModal').close()" class="px-4 py-2.5 border-0 bg-transparent text-on-surface-variant font-label-md cursor-pointer rounded-lg hover:bg-surface-container-highest transition-colors">Cancel</button>
            <button type="submit" class="bg-primary text-on-primary border-0 px-5 py-2.5 rounded-lg font-label-md cursor-pointer hover:brightness-110 active:scale-95 transition-all shadow-lg flex items-center gap-2">
                Deploy Schedule <span class="material-symbols-outlined text-[16px]">send</span>
            </button>
        </div>
    </form>
    <style>dialog::backdrop { background-color: rgba(0, 0, 0, 0.6); backdrop-filter: blur(4px); }</style>
</dialog>

<!-- ============================================ -->
<!-- EDIT MODAL: Reschedule / Edit -->
<!-- ============================================ -->
<dialog id="editModal" class="bg-surface-container-high border border-outline-variant/30 rounded-2xl shadow-2xl p-0 w-full max-w-md m-auto backdrop:bg-black/60 backdrop:backdrop-blur-sm text-on-surface">
    <div class="px-md py-4 border-b border-outline-variant/20 flex justify-between items-center">
        <h3 class="font-headline-sm m-0 flex items-center gap-xs">
            <span class="material-symbols-outlined text-secondary">edit_calendar</span>
            Reschedule
        </h3>
        <button type="button" onclick="document.getElementById('editModal').close()" class="bg-transparent border-0 text-on-surface-variant hover:text-on-surface cursor-pointer p-0"><span class="material-symbols-outlined">close</span></button>
    </div>
    <form id="editForm" method="POST" action="" class="p-md space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block font-label-md mb-2 text-on-surface-variant">Select Train</label>
            <select name="train_id" id="editTrainId" required class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg py-2.5 px-3 text-on-surface outline-none focus:border-primary transition-colors">
                @foreach($trains as $train)
                    <option value="{{ $train->id }}">
                        {{ $train->train_number }}
                        @if($train->route && $train->route->originStation && $train->route->destinationStation)
                            ({{ $train->route->originStation->name }} → {{ $train->route->destinationStation->name }})
                        @endif
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block font-label-md mb-2 text-on-surface-variant">New Departure Date & Time</label>
            <input type="datetime-local" name="departure_time" id="editDepartureTime" required class="w-full bg-surface-container-lowest border border-outline-variant/30 rounded-lg py-2.5 px-3 text-on-surface outline-none focus:border-primary transition-colors">
        </div>
        <div class="bg-yellow-500/5 rounded-lg p-sm border border-yellow-500/20">
            <div class="flex items-center gap-xs text-[11px] text-yellow-400">
                <span class="material-symbols-outlined text-[16px]">info</span>
                <span>Rescheduling will release the current rake and re-run AI allocation for the best available match.</span>
            </div>
        </div>
        <div class="flex justify-end gap-3 pt-2">
            <button type="button" onclick="document.getElementById('editModal').close()" class="px-4 py-2.5 border-0 bg-transparent text-on-surface-variant font-label-md cursor-pointer rounded-lg hover:bg-surface-container-highest transition-colors">Cancel</button>
            <button type="submit" class="bg-secondary text-on-secondary border-0 px-5 py-2.5 rounded-lg font-label-md cursor-pointer hover:brightness-110 active:scale-95 transition-all shadow-lg flex items-center gap-2">
                Reschedule <span class="material-symbols-outlined text-[16px]">update</span>
            </button>
        </div>
    </form>
</dialog>

@push('scripts')
<script>
    function openEditModal(scheduleId, trainId, departureTime) {
        const form = document.getElementById('editForm');
        form.action = '/scheduling/' + scheduleId;
        
        document.getElementById('editTrainId').value = trainId;
        document.getElementById('editDepartureTime').value = departureTime;
        
        document.getElementById('editModal').showModal();
    }
</script>
@endpush
</x-app-layout>
