<x-app-layout>
    <div class="row g-4 mb-4 align-items-center fade-in-up">
        <div class="col-sm-8">
            <h1 class="display-6 fw-bold mb-1">Platform Settings</h1>
            <p class="text-muted mb-0">System configuration and operational parameters.</p>
        </div>
        <div class="col-sm-4 text-sm-end">
            <button class="btn btn-primary rounded-pill px-4 shadow-sm text-white fw-bold">
                <i class="bi bi-save me-2"></i>Save Config
            </button>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                <div class="card-header bg-transparent border-bottom-0 p-4 pb-0">
                    <h5 class="fw-bold mb-0"><i class="bi bi-sliders text-primary me-2"></i>AI Scheduling Preferences</h5>
                </div>
                <div class="card-body p-4">
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted uppercase tracking-wider">Optimization Target</label>
                        <select class="form-select border-0 bg-light rounded-3 shadow-none p-3 fw-medium">
                            <option>Balance Load & Speed</option>
                            <option>Minimize Turnaround Time</option>
                            <option>Maximize Asset Uptime</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch ps-0 d-flex justify-content-between align-items-center">
                            <label class="form-check-label fw-bold text-dark" for="autoReroute">Enable Autonomous Rerouting</label>
                            <input class="form-check-input ms-0 mt-0 focus-ring-0" type="checkbox" role="switch" id="autoReroute" checked style="width: 40px; height: 20px;">
                        </div>
                        <p class="text-muted small mt-1">Allow the AI to automatically redirect assets when congestion exceeds 80%.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-header bg-transparent border-bottom-0 p-4 pb-0">
                    <h5 class="fw-bold mb-0"><i class="bi bi-bell text-warning me-2"></i>Alerts Strategy</h5>
                </div>
                <div class="card-body p-4">
                    <div class="form-check form-switch ps-0 d-flex justify-content-between align-items-center mb-3 border-bottom pb-3">
                        <label class="form-check-label fw-bold text-dark" for="smsAlerts">SMS Escalation</label>
                        <input class="form-check-input ms-0 mt-0" type="checkbox" role="switch" id="smsAlerts" checked>
                    </div>
                    <div class="form-check form-switch ps-0 d-flex justify-content-between align-items-center mb-3 border-bottom pb-3">
                        <label class="form-check-label fw-bold text-dark" for="emailAlerts">Daily Digets Email</label>
                        <input class="form-check-input ms-0 mt-0" type="checkbox" role="switch" id="emailAlerts" checked>
                    </div>
                    <div class="form-check form-switch ps-0 d-flex justify-content-between align-items-center">
                        <label class="form-check-label fw-bold text-dark" for="pushAlerts">Push Notifications</label>
                        <input class="form-check-input ms-0 mt-0" type="checkbox" role="switch" id="pushAlerts">
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
