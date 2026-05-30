<x-app-layout>
    <div class="row g-4 mb-4 align-items-center fade-in-up">
        <div class="col-sm-8">
            <h1 class="display-6 fw-bold mb-1">Predictive Maintenance</h1>
            <p class="text-muted mb-0">AI-driven repair scheduling and predictive asset alerts.</p>
        </div>
        <div class="col-sm-4 text-sm-end">
            <button class="btn btn-warning rounded-pill px-4 shadow-sm text-dark fw-bold">
                <i class="bi bi-tools me-2"></i>Schedule Service
            </button>
        </div>
    </div>

    <!-- Stats -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-muted fw-bold mb-0 uppercase tracking-wider text-xs">Critcial Alerts</h6>
                        <div class="bg-danger bg-opacity-10 text-danger p-2 rounded-3"><i class="bi bi-exclamation-triangle-fill fs-5"></i></div>
                    </div>
                    <div class="d-flex align-items-end gap-2">
                        <h2 class="display-5 fw-black mb-0 text-dark">3</h2>
                        <span class="text-danger fw-bold small mb-2">Priority High</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-muted fw-bold mb-0 uppercase tracking-wider text-xs">Upcoming Services</h6>
                        <div class="bg-warning bg-opacity-10 text-warning p-2 rounded-3"><i class="bi bi-calendar-event fs-5"></i></div>
                    </div>
                    <div class="d-flex align-items-end gap-2">
                        <h2 class="display-5 fw-black mb-0 text-dark">12</h2>
                        <span class="text-muted fw-bold small mb-2">Next 7 Days</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-muted fw-bold mb-0 uppercase tracking-wider text-xs">Fleet Health Avg</h6>
                        <div class="bg-success bg-opacity-10 text-success p-2 rounded-3"><i class="bi bi-heart-pulse-fill fs-5"></i></div>
                    </div>
                    <div class="d-flex align-items-end gap-2">
                        <h2 class="display-5 fw-black mb-0 text-dark">89%</h2>
                        <span class="text-success fw-bold small mb-2">+2% Improve</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alerts Table -->
    <div class="card table-card border-0 shadow-sm mb-4 bg-white rounded-4 overflow-hidden">
        <div class="card-header bg-transparent border-bottom-0 p-4 pb-0">
            <h5 class="fw-bold mb-0"><i class="bi bi-robot text-primary me-2"></i>AI Failure Predictions</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 border-top mt-3">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 text-xs text-muted uppercase tracking-wider fw-bold">Target Asset</th>
                            <th class="text-xs text-muted uppercase tracking-wider fw-bold">Confidence Score</th>
                            <th class="text-xs text-muted uppercase tracking-wider fw-bold">Predicted Issue</th>
                            <th class="text-xs text-muted uppercase tracking-wider fw-bold">Action Required</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="ps-4">
                                <span class="fw-bold text-dark">Rake RK-404</span>
                                <div class="small text-muted">Hub: Mumbai Central</div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-bold text-danger">92%</span>
                                    <div class="progress rounded-pill flex-grow-1" style="height: 6px; width: 60px;">
                                        <div class="progress-bar bg-danger" style="width: 92%"></div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-10 rounded-pill px-3 py-2">Brake Pad Wear</span></td>
                            <td><button class="btn btn-sm btn-light rounded-pill border fw-bold text-xs"><i class="bi bi-tools me-1"></i> Sync Work Order</button></td>
                        </tr>
                        <tr>
                            <td class="ps-4">
                                <span class="fw-bold text-dark">Rake RK-102</span>
                                <div class="small text-muted">Hub: Delhi Junction</div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-bold text-warning">78%</span>
                                    <div class="progress rounded-pill flex-grow-1" style="height: 6px; width: 60px;">
                                        <div class="progress-bar bg-warning" style="width: 78%"></div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-10 rounded-pill px-3 py-2">Coupler Stress</span></td>
                            <td><button class="btn btn-sm btn-light rounded-pill border fw-bold text-xs"><i class="bi bi-tools me-1"></i> Sync Work Order</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
