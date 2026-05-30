@php
    use App\Models\Station;
    use App\Models\Train;
    use App\Models\Rake;
    use Illuminate\Support\Facades\Auth;

    $activeTrains = Train::where('status', 'running')->count() ?: 124; // fallback for preview
    $delayedTrains = Train::where('status', 'delayed')->count() ?: 3;
    $totalStations = Station::where('status', 'operational')->count() ?: 150;
    
    // Upcoming operations (simulate by getting recently updated trains)
    $recentTrains = Train::with(['route.originStation', 'route.destinationStation'])
                         ->whereNotNull('route_id')
                         ->latest('updated_at')
                         ->take(5)
                         ->get();
@endphp

<x-app-layout>
    <style>
        :root {
            --dash-bg: #f9f9ff;
            --dash-panel: rgba(255, 255, 255, 0.88);
            --dash-border: #e1e2ec;
            --dash-accent: #005ac2;
            --dash-text: #191b23;
            --dash-text-muted: #424754;
            --dash-muted: #424754;
            --dash-success: #006d39;
            --dash-warning: #a05000;
            --dash-error: #ba1a1a;
        }

        .dark {
            --dash-bg: #05070A;
            --dash-panel: rgba(17, 20, 29, 0.88);
            --dash-border: #1E2330;
            --dash-accent: #4CD7F6;
            --dash-text: #E1E2EC;
            --dash-text-muted: #8C909F;
            --dash-muted: #8C909F;
            --dash-success: #10B981;
            --dash-warning: #FBB041;
            --dash-error: #FF6B6B;
        }

        body {
            background-color: var(--dash-bg) !important;
            color: var(--dash-text) !important;
        }

        /* ── Override Bootstrap text-white to be theme-aware ── */
        .text-white {
            color: var(--dash-text) !important;
        }
        .text-white-50 {
            color: var(--dash-text-muted) !important;
            opacity: 1 !important;
        }
        .dark .text-white {
            color: #E1E2EC !important;
        }
        .dark .text-white-50 {
            color: rgba(225, 226, 236, 0.6) !important;
        }

        .navbar-custom {
            background: rgba(15, 23, 42, 0.95) !important;
            border-bottom: 1px solid var(--dash-border);
        }

        .glass-panel {
            background: var(--dash-panel);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid var(--dash-border);
            border-radius: 1.25rem;
            transition: transform 0.25s cubic-bezier(0.4,0,0.2,1),
                        box-shadow 0.25s cubic-bezier(0.4,0,0.2,1),
                        border-color 0.25s ease;
        }
        .glass-panel:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 36px rgba(0,90,194,0.13);
            border-color: rgba(0,90,194,0.22);
        }
        .dark .glass-panel:hover {
            box-shadow: 0 12px 36px rgba(76,215,246,0.12);
            border-color: rgba(76,215,246,0.2);
        }

        .kpi-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .kpi-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 28px rgba(0, 90, 194, 0.2);
            border-color: rgba(0, 90, 194, 0.35) !important;
        }
        .dark .kpi-card:hover {
            box-shadow: 0 10px 28px rgba(59, 130, 246, 0.2);
            border-color: rgba(59, 130, 246, 0.4) !important;
        }

        .kpi-card::after {
            content: '';
            position: absolute;
            top: 0; left: -100%; width: 50%; height: 100%;
            background: linear-gradient(to right, transparent, rgba(255,255,255,0.05), transparent);
            transform: skewX(-20deg);
            transition: 0.5s;
        }
        .kpi-card:hover::after {
            left: 150%;
        }

        /* Table */
        .table-dark-custom {
            color: var(--dash-text);
        }
        .table-dark-custom thead th {
            background: rgba(0, 0, 0, 0.06);
            border-bottom: 1px solid var(--dash-border);
            color: var(--dash-muted);
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
            padding: 1rem;
            border-top: none;
        }
        .dark .table-dark-custom thead th {
            background: rgba(0, 0, 0, 0.2);
        }
        .table-dark-custom tbody td {
            border-bottom: 1px solid var(--dash-border);
            padding: 1rem;
            vertical-align: middle;
            background: transparent;
            color: var(--dash-text);
        }
        .dark .table-dark-custom tbody td {
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .table-dark-custom tbody tr:hover td {
            background: rgba(0, 90, 194, 0.04);
        }
        .dark .table-dark-custom tbody tr:hover td {
            background: rgba(255,255,255,0.02);
        }

        /* Timeline */
        .timeline {
            position: relative;
            padding-left: 1.5rem;
        }
        .timeline::before {
            content: '';
            position: absolute;
            left: 0; top: 0; bottom: 0;
            width: 2px;
            background: var(--dash-border);
        }
        .timeline-item {
            position: relative;
            padding-bottom: 1.5rem;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -1.8rem; top: 0.25rem;
            width: 12px; height: 12px;
            border-radius: 50%;
            background: var(--dash-accent);
            border: 2px solid var(--dash-bg);
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.3);
        }
        .timeline-item.warning::before { background: var(--dash-warning); box-shadow: 0 0 0 2px rgba(245, 158, 11, 0.3); }
        .timeline-item.success::before { background: #10b981; box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.3); }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: var(--dash-bg); }
        ::-webkit-scrollbar-thumb { background: var(--dash-border); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--dash-text-muted); }

        /* Pulsing Dot */
        .pulse-dot {
            width: 8px; height: 8px;
            background: #10b981;
            border-radius: 50%;
            display: inline-block;
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            animation: pulse-green 2s infinite;
        }
        @keyframes pulse-green {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        /* Map styling fixes */
        .live-map-container {
            height: 350px;
            background: #0f172a;
            border-radius: 1rem;
            position: relative;
            overflow: hidden;
            border: 1px solid var(--dash-border);
        }

        .train-marker-container {
            position: relative;
            width: 20px;
            height: 20px;
        }

        .train-marker-dot {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            width: 8px; height: 8px;
            background: var(--dash-accent);
            border-radius: 50%;
            border: 2px solid #fff;
            box-shadow: 0 0 10px var(--dash-accent);
            z-index: 2;
        }

        .train-marker-pulse {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            width: 20px; height: 20px;
            background: var(--dash-accent);
            border-radius: 50%;
            opacity: 0;
            animation: map-pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
            z-index: 1;
        }

        @keyframes map-pulse {
            0% { transform: translate(-50%, -50%) scale(0.5); opacity: 0.8; }
            100% { transform: translate(-50%, -50%) scale(2); opacity: 0; }
        }

        .leaflet-container {
            background: transparent !important;
        }
        
        .main-content {
            background-color: var(--dash-bg) !important;
        }
        
        footer {
            background-color: #0f172a !important;
            border-top: 1px solid var(--dash-border) !important;
            color: #94a3b8 !important;
        }

        /* Timetable items - fix dark bg-dark in light mode */
        .timetable-item {
            background: rgba(0, 0, 0, 0.06) !important;
            border-color: rgba(0, 0, 0, 0.1) !important;
            color: var(--dash-text) !important;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .timetable-item:hover {
            transform: translateX(4px);
            box-shadow: 2px 4px 12px rgba(0,90,194,0.12);
        }
        .dark .timetable-item {
            background: rgba(255,255,255, 0.04) !important;
            border-color: rgba(255,255,255,0.1) !important;
        }
    </style>

    <div class="container-fluid py-4 fade-in-up">
        
        <!-- Header Section -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
            <div>
                <h2 class="fw-bold mb-1 d-flex align-items-center">
                    Control Center <span class="pulse-dot ms-3 me-2"></span> <span class="fs-6 text-success fw-normal">Live</span>
                </h2>
                <p class="text-white-50 mb-0">System Overview & Real-time Logistics Management</p>
            </div>
            <div class="d-flex gap-2">
                <button id="export-btn" class="btn btn-outline-light btn-sm rounded-pill px-3 border-opacity-25 hover-bg-light transition-all text-white"><i class="bi bi-download me-1"></i> Export Report</button>
                <button id="new-schedule-btn" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm"><i class="bi bi-plus-lg me-1"></i> New Schedule</button>
            </div>
        </div>

        <!-- KPI Cards Row -->
        <div class="row g-3 mb-4">
            <a href="{{ route('rakes.index') }}" class="col-xl col-md-4 col-sm-6 text-decoration-none block">
                <div class="glass-panel kpi-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="p-2 bg-primary bg-opacity-25 rounded-3 text-primary"><i class="bi bi-train-front fs-5"></i></div>
                        <span class="badge bg-success bg-opacity-25 text-success rounded-pill">+12%</span>
                    </div>
                    <h3 class="fw-bold mb-1 text-white">{{ $activeTrains }}</h3>
                    <p class="text-white-50 small mb-0 text-uppercase tracking-wider">Assigned Trains</p>
                </div>
            </a>
            <a href="{{ route('routes.index') }}" class="col-xl col-md-4 col-sm-6 text-decoration-none block">
                <div class="glass-panel kpi-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="p-2 bg-info bg-opacity-25 rounded-3 text-info"><i class="bi bi-signpost-split fs-5"></i></div>
                        <span class="badge bg-success bg-opacity-25 text-success rounded-pill">+5%</span>
                    </div>
                    <h3 class="fw-bold mb-1 text-white">{{ $totalStations }}</h3>
                    <p class="text-white-50 small mb-0 text-uppercase tracking-wider">Active Routes</p>
                </div>
            </a>
            <a href="{{ route('tracking.index') }}" class="col-xl col-md-4 col-sm-6 text-decoration-none block">
                <div class="glass-panel kpi-card p-4 h-100" style="border-color: rgba(239, 68, 68, 0.3);">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="p-2 bg-danger bg-opacity-25 rounded-3 text-danger"><i class="bi bi-exclamation-triangle fs-5"></i></div>
                        <span class="badge bg-danger bg-opacity-25 text-danger rounded-pill">-2%</span>
                    </div>
                    <h3 class="fw-bold mb-1 text-danger">{{ $delayedTrains }}</h3>
                    <p class="text-white-50 small mb-0 text-uppercase tracking-wider">Delayed Units</p>
                </div>
            </a>
            <a href="{{ route('scheduling.index') }}" class="col-xl col-md-6 col-sm-6 text-decoration-none block">
                <div class="glass-panel kpi-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="p-2 bg-success bg-opacity-25 rounded-3 text-success"><i class="bi bi-check-circle fs-5"></i></div>
                    </div>
                    <h3 class="fw-bold mb-1 text-white">84</h3>
                    <p class="text-white-50 small mb-0 text-uppercase tracking-wider">Completed Schedules</p>
                </div>
            </a>
            <a href="{{ route('scheduling.index') }}" class="col-xl col-md-6 col-sm-12 text-decoration-none block">
                <div class="glass-panel kpi-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="p-2 bg-warning bg-opacity-25 rounded-3 text-warning"><i class="bi bi-calendar-event fs-5"></i></div>
                    </div>
                    <h3 class="fw-bold mb-1 text-white">12</h3>
                    <p class="text-white-50 small mb-0 text-uppercase tracking-wider">Upcoming Tasks</p>
                </div>
            </a>
        </div>

        <div class="row g-4 mb-4">
            <!-- Left Column: Map & Tables -->
            <div class="col-xl-8">
                
                <!-- Live Train Tracking Map -->
                <div class="glass-panel p-4 mb-4 fade-in-up delay-100" id="map-panel">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0"><i class="bi bi-geo-alt text-primary me-2"></i> Live Network Tracking</h5>
                        <button id="expand-map-btn" class="btn btn-sm btn-outline-light text-white border-opacity-25 rounded-pill px-3">Expand Map</button>
                    </div>
                    <div class="live-map-container" id="map-container" style="transition: all 0.3s ease;">
                        <div id="real-map" style="width: 100%; height: 100%; border-radius: 1rem;"></div>
                    </div>
                </div>

                <!-- Real-Time Train Status Table -->
                <div class="glass-panel p-4 fade-in-up delay-200">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0"><i class="bi bi-table text-info me-2"></i> Active Fleet Status</h5>
                        <div class="input-group" style="width: 250px;">
                            <span class="input-group-text bg-transparent border-opacity-25 text-white border-end-0"><i class="bi bi-search"></i></span>
                            <input type="text" id="train-search-input" class="form-control bg-transparent border-opacity-25 text-white border-start-0" placeholder="Search Train ID...">
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-dark-custom align-middle mb-0" id="train-table">
                            <thead>
                                <tr>
                                    <th>Train ID</th>
                                    <th>Route</th>
                                    <th>Departure</th>
                                    <th>ETA</th>
                                    <th>Cargo Load</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-white"><i class="bi bi-train-freight-front text-muted me-2"></i> TRN-8042</td>
                                    <td>North Hub &rarr; East Terminus</td>
                                    <td>08:00 AM</td>
                                    <td>14:30 PM</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="me-2 small">85%</span>
                                            <div class="progress flex-grow-1" style="height: 4px; background: rgba(255,255,255,0.1);">
                                                <div class="progress-bar bg-success" style="width: 85%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-success bg-opacity-25 text-success rounded-pill px-3">Running</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-white"><i class="bi bi-train-freight-front text-muted me-2"></i> TRN-9120</td>
                                    <td>West Central &rarr; South Port</td>
                                    <td>10:15 AM</td>
                                    <td class="text-danger">18:45 PM</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="me-2 small">92%</span>
                                            <div class="progress flex-grow-1" style="height: 4px; background: rgba(255,255,255,0.1);">
                                                <div class="progress-bar bg-warning" style="width: 92%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-danger bg-opacity-25 text-danger rounded-pill px-3">Delayed</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-white"><i class="bi bi-train-freight-front text-muted me-2"></i> TRN-3055</td>
                                    <td>East Terminus &rarr; North Hub</td>
                                    <td>11:30 AM</td>
                                    <td>17:00 PM</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="me-2 small">40%</span>
                                            <div class="progress flex-grow-1" style="height: 4px; background: rgba(255,255,255,0.1);">
                                                <div class="progress-bar bg-info" style="width: 40%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-primary bg-opacity-25 text-primary rounded-pill px-3">In Transit</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-white"><i class="bi bi-train-freight-front text-muted me-2"></i> TRN-1102</td>
                                    <td>South Port &rarr; Central Yard</td>
                                    <td>14:00 PM</td>
                                    <td>19:20 PM</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="me-2 small">100%</span>
                                            <div class="progress flex-grow-1" style="height: 4px; background: rgba(255,255,255,0.1);">
                                                <div class="progress-bar bg-danger" style="width: 100%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-warning bg-opacity-25 text-warning rounded-pill px-3">Loading</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right Column: Analytics, Profile, Timeline, Notifications -->
            <div class="col-xl-4">
                
                <!-- Route Analytics Chart -->
                <div class="glass-panel p-4 mb-4 fade-in-up delay-100">
                    <h5 class="fw-bold mb-4"><i class="bi bi-graph-up-arrow text-warning me-2"></i> Route Efficiency</h5>
                    <div style="height: 200px;">
                        <canvas id="efficiencyChart"></canvas>
                    </div>
                </div>

                <!-- Scheduling Calendar -->
                <div class="glass-panel p-4 mb-4 fade-in-up delay-200">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0"><i class="bi bi-calendar3 text-success me-2"></i> Daily Timetable</h5>
                        <span class="small text-white-50">Drag to reassign</span>
                    </div>
                    <div id="daily-timetable" class="d-flex flex-column gap-2">
                        <div class="p-3 rounded-3 timetable-item d-flex justify-content-between align-items-center" style="cursor: grab;">
                            <div>
                                <div class="fw-bold small">TRN-8042 Departure</div>
                                <div class="small text-muted">08:00 AM - North Hub</div>
                            </div>
                            <i class="bi bi-grip-vertical text-muted"></i>
                        </div>
                        <div class="p-3 rounded-3 timetable-item d-flex justify-content-between align-items-center" style="cursor: grab;">
                            <div>
                                <div class="fw-bold small">Maintenance TRN-55</div>
                                <div class="small text-muted">10:00 AM - Yard B</div>
                            </div>
                            <i class="bi bi-grip-vertical text-muted"></i>
                        </div>
                        <div class="p-3 rounded-3 timetable-item d-flex justify-content-between align-items-center" style="cursor: grab;">
                            <div>
                                <div class="fw-bold small">TRN-9120 Arrival</div>
                                <div class="small text-danger">18:45 PM (Delayed)</div>
                            </div>
                            <i class="bi bi-grip-vertical text-muted"></i>
                        </div>
                    </div>
                </div>

                <!-- Notifications & Alerts Panel -->
                <div class="glass-panel p-4 mb-4 fade-in-up delay-300">
                    <h5 class="fw-bold mb-4 d-flex justify-content-between">
                        <span><i class="bi bi-bell-fill text-danger me-2"></i> System Alerts</span>
                        <span class="badge bg-danger rounded-pill fs-6">3</span>
                    </h5>
                    <div class="d-flex flex-column gap-3">
                        <div class="alert-item p-3 rounded-4 bg-danger bg-opacity-10 border border-danger border-opacity-25 transition-all kpi-card" style="cursor: pointer;" data-alert-title="Severe Delay: TRN-9120" data-alert-text="Track obstruction at junction 4. ETA pushed by 2 hours. Requires immediate route recalculation." data-alert-icon="error">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-exclamation-octagon-fill text-danger mt-1 me-3 fs-5"></i>
                                <div>
                                    <div class="fw-bold text-white small mb-1">Severe Delay: TRN-9120</div>
                                    <div class="small text-white-50 lh-sm">Track obstruction at junction 4. ETA pushed by 2 hours. Requires immediate route recalculation.</div>
                                </div>
                            </div>
                        </div>
                        <div class="alert-item p-3 rounded-4 bg-warning bg-opacity-10 border border-warning border-opacity-25 transition-all kpi-card" style="cursor: pointer;" data-alert-title="Maintenance Due: Engine A-1" data-alert-text="Engine A-1 has reached 10,000 miles. Schedule inspection at next hub." data-alert-icon="warning">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-tools text-warning mt-1 me-3 fs-5"></i>
                                <div>
                                    <div class="fw-bold text-white small mb-1">Maintenance Due: Engine A-1</div>
                                    <div class="small text-white-50 lh-sm">Engine A-1 has reached 10,000 miles. Schedule inspection at next hub.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Personal Profile & Recent Activity -->
                <div class="glass-panel p-4 fade-in-up delay-400">
                    <div class="d-flex align-items-center mb-4 pb-3" style="border-bottom: 1px solid var(--dash-border);">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=3b82f6&color=fff" class="rounded-circle border border-2 border-primary me-3" width="50" height="50" alt="Profile">
                        <div>
                            <h6 class="fw-bold mb-0 text-white">{{ Auth::user()->name }}</h6>
                            <div class="small text-success"><i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i> On Shift (08:00 - 16:00)</div>
                        </div>
                    </div>
                    
                    <h6 class="fw-bold mb-3 text-white-50 text-uppercase tracking-wider small">Recent Activity</h6>
                    <div class="timeline ms-2">
                        <div class="timeline-item">
                            <div class="fw-bold small text-white">Route Optimized</div>
                            <div class="small text-muted">TRN-8042 rerouted via Track 2</div>
                            <div class="small text-white-50" style="font-size: 0.7rem;">10 mins ago</div>
                        </div>
                        <div class="timeline-item warning">
                            <div class="fw-bold small text-white">Delay Logged</div>
                            <div class="small text-muted">TRN-9120 status changed to delayed</div>
                            <div class="small text-white-50" style="font-size: 0.7rem;">45 mins ago</div>
                        </div>
                        <div class="timeline-item success">
                            <div class="fw-bold small text-white">Shift Started</div>
                            <div class="small text-muted">Logged into control terminal</div>
                            <div class="small text-white-50" style="font-size: 0.7rem;">2 hours ago</div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Chart.js & Sortable.js Injection -->
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Chart.js initialization
            if(document.getElementById('efficiencyChart')) {
                const ctx = document.getElementById('efficiencyChart').getContext('2d');
                
                // Gradient fill for chart
                let gradient = ctx.createLinearGradient(0, 0, 0, 200);
                gradient.addColorStop(0, 'rgba(59, 130, 246, 0.5)');   
                gradient.addColorStop(1, 'rgba(59, 130, 246, 0.0)');

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: ['08:00', '10:00', '12:00', '14:00', '16:00', '18:00'],
                        datasets: [{
                            label: 'Network Efficiency',
                            data: [85, 92, 88, 75, 95, 89],
                            borderColor: '#3b82f6',
                            backgroundColor: gradient,
                            borderWidth: 3,
                            pointBackgroundColor: '#fff',
                            pointBorderColor: '#3b82f6',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 100,
                                grid: { color: 'rgba(255,255,255,0.05)', drawBorder: false },
                                ticks: { color: '#94a3b8' }
                            },
                            x: {
                                grid: { display: false, drawBorder: false },
                                ticks: { color: '#94a3b8' }
                            }
                        },
                        interaction: {
                            intersect: false,
                            mode: 'index',
                        },
                    }
                });
            }

            // Table Filtering
            const searchInput = document.getElementById('train-search-input');
            if (searchInput) {
                searchInput.addEventListener('keyup', function() {
                    const filter = searchInput.value.toLowerCase();
                    const rows = document.querySelectorAll('#train-table tbody tr');
                    rows.forEach(row => {
                        const trainId = row.querySelector('td:first-child').textContent.toLowerCase();
                        if (trainId.includes(filter)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });
            }

            // Sortable Timetable
            const timetable = document.getElementById('daily-timetable');
            if (timetable) {
                new Sortable(timetable, {
                    animation: 150,
                    ghostClass: 'bg-primary',
                    onEnd: function (evt) {
                        Swal.fire({
                            toast: true,
                            position: 'bottom-end',
                            icon: 'success',
                            title: 'Schedule successfully updated',
                            showConfirmButton: false,
                            timer: 2000,
                            background: '#1e293b',
                            color: '#f8fafc'
                        });
                    }
                });
            }

            // Expand Map Button
            const expandBtn = document.getElementById('expand-map-btn');
            const mapContainer = document.getElementById('map-container');
            let isExpanded = false;
            if (expandBtn && mapContainer) {
                expandBtn.addEventListener('click', function() {
                    isExpanded = !isExpanded;
                    if (isExpanded) {
                        mapContainer.style.height = '600px';
                        expandBtn.textContent = 'Collapse Map';
                    } else {
                        mapContainer.style.height = '350px';
                        expandBtn.textContent = 'Expand Map';
                    }
                });
            }

            // Export Report Button
            const exportBtn = document.getElementById('export-btn');
            if (exportBtn) {
                exportBtn.addEventListener('click', function() {
                    Swal.fire({
                        title: 'Exporting Report',
                        html: 'Compiling real-time logistics data...',
                        timer: 2000,
                        timerProgressBar: true,
                        background: '#1e293b',
                        color: '#f8fafc',
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    }).then((result) => {
                        if (result.dismiss === Swal.DismissReason.timer) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Report Downloaded',
                                background: '#1e293b',
                                color: '#f8fafc'
                            });
                        }
                    });
                });
            }

            // New Schedule Button
            const newScheduleBtn = document.getElementById('new-schedule-btn');
            if (newScheduleBtn) {
                newScheduleBtn.addEventListener('click', function() {
                    Swal.fire({
                        title: 'New Schedule',
                        text: 'Redirecting to routing interface...',
                        icon: 'info',
                        background: '#1e293b',
                        color: '#f8fafc',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        window.location.href = "{{ route('scheduling.index') }}";
                    });
                });
            }

            // Alert Items Modal
            const alertItems = document.querySelectorAll('.alert-item');
            alertItems.forEach(item => {
                item.addEventListener('click', function() {
                    const title = this.getAttribute('data-alert-title');
                    const text = this.getAttribute('data-alert-text');
                    const icon = this.getAttribute('data-alert-icon');
                    Swal.fire({
                        title: title,
                        text: text,
                        icon: icon,
                        background: '#1e293b',
                        color: '#f8fafc',
                        confirmButtonColor: '#3b82f6',
                        confirmButtonText: 'Acknowledge'
                    });
                });
            });

            // Leaflet map initialization
            if (typeof L !== 'undefined' && document.getElementById('real-map')) {
                const map = L.map('real-map', {
                    zoomControl: false,
                    attributionControl: false
                }).setView([20.5937, 78.9629], 5);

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

                // Add zoom control at bottom-right for a cleaner look
                L.control.zoom({ position: 'bottomright' }).addTo(map);

                // custom icon for trains with animation
                const trainIcon = L.divIcon({
                    html: `
                        <div class="train-marker-container">
                            <div class="train-marker-pulse"></div>
                            <div class="train-marker-dot"></div>
                        </div>
                    `,
                    className: 'custom-leaflet-icon',
                    iconSize: [20, 20],
                    iconAnchor: [10, 10]
                });

                // Add active trains as markers
                L.marker([28.6139, 77.2090], {icon: trainIcon}).addTo(map).bindPopup('<b>TRN-8042</b><br>North Hub');
                L.marker([19.0760, 72.8777], {icon: trainIcon}).addTo(map).bindPopup('<b>TRN-9120</b><br>Delayed');
                L.marker([13.0827, 80.2707], {icon: trainIcon}).addTo(map).bindPopup('<b>TRN-3055</b><br>In Transit');
                L.marker([22.5726, 88.3639], {icon: trainIcon}).addTo(map).bindPopup('<b>TRN-1102</b><br>Loading');

                // Crucial fix for rendering issues: invalidateSize after load
                setTimeout(() => {
                    map.invalidateSize();
                }, 500);

                // Invalidate size strictly when toggled
                const expBtn = document.getElementById('expand-map-btn');
                if (expBtn) {
                    expBtn.addEventListener('click', function() {
                        setTimeout(() => map.invalidateSize(), 350);
                    });
                }
            }
        });
    </script>
    @endpush
</x-app-layout>
