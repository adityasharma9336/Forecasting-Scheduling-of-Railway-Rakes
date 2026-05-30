<x-app-layout>
    <div class="row g-4 mb-4 align-items-center fade-in-up">
        <div class="col-sm-8">
            <h1 class="display-6 fw-bold mb-1">System Audit Logs</h1>
            <p class="text-muted mb-0">Immutable compliance record of all platform activity.</p>
        </div>
        <div class="col-sm-4 text-sm-end">
            <div class="input-group input-group-sm shadow-sm rounded-pill overflow-hidden border">
                <span class="input-group-text bg-white border-0 ps-3"><i class="bi bi-search text-muted"></i></span>
                <input type="text" class="form-control border-0 shadow-none" placeholder="Search logs...">
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm bg-white rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="list-group list-group-flush">
                <div class="list-group-item p-4 hover-bg-light border-bottom">
                    <div class="d-flex align-items-start gap-3">
                        <div class="bg-primary bg-opacity-10 text-primary p-2 rounded-circle mt-1">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold text-dark">Auto-Scheduling Triggered</span>
                                <span class="text-muted small fw-bold">10:45 AM</span>
                            </div>
                            <p class="text-muted small mb-1">System auto-scheduled 12 rakes for the Western corridor.</p>
                            <span class="badge bg-light text-dark border rounded-pill fw-bold text-[10px]">User: System</span>
                        </div>
                    </div>
                </div>
                <div class="list-group-item p-4 hover-bg-light border-bottom">
                    <div class="d-flex align-items-start gap-3">
                        <div class="bg-success bg-opacity-10 text-success p-2 rounded-circle mt-1">
                            <i class="bi bi-person-check"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold text-dark">User Session Login</span>
                                <span class="text-muted small fw-bold">09:12 AM</span>
                            </div>
                            <p class="text-muted small mb-1">Successful authentication from IP 192.168.1.45</p>
                            <span class="badge bg-light text-dark border rounded-pill fw-bold text-[10px]">User: admin@railpulse.ai</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
