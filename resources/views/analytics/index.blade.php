<x-app-layout>
    <div class="row g-4 mb-4 align-items-center fade-in-up">
        <div class="col-sm-8">
            <h1 class="display-6 fw-bold mb-1">Network Analytics</h1>
            <p class="text-muted mb-0">System-wide performance tracking and resource utilization metrics.</p>
        </div>
        <div class="col-sm-4 text-sm-end">
            <button class="btn btn-primary rounded-pill px-4 shadow-sm text-white fw-bold">
                <i class="bi bi-download me-2"></i>Export Report
            </button>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white p-4">
                <h6 class="fw-bold text-dark mb-4 uppercase tracking-wider text-sm"><i class="bi bi-graph-up-arrow text-primary me-2"></i>Weekly Tonnage vs Target</h6>
                <div style="height: 300px;">
                    <canvas id="tonnageChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white p-4">
                <h6 class="fw-bold text-dark mb-4 uppercase tracking-wider text-sm"><i class="bi bi-pie-chart text-primary me-2"></i>Resource Allocation</h6>
                <div style="height: 250px;" class="d-flex align-items-center justify-content-center">
                    <canvas id="allocationChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Secondary Stats -->
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-dark mb-4 uppercase tracking-wider text-sm">Route Efficiency Index</h6>
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="fw-bold small text-muted">Delhi - Mumbai</span>
                                <span class="fw-bold small text-success">96%</span>
                            </div>
                            <div class="progress rounded-pill bg-light" style="height: 6px;">
                                <div class="progress-bar bg-success" style="width: 96%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="fw-bold small text-muted">Chennai - Kolkata</span>
                                <span class="fw-bold small text-warning">82%</span>
                            </div>
                            <div class="progress rounded-pill bg-light" style="height: 6px;">
                                <div class="progress-bar bg-warning" style="width: 82%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="fw-bold small text-muted">Hyderabad - Bangalore</span>
                                <span class="fw-bold small text-primary">91%</span>
                            </div>
                            <div class="progress rounded-pill bg-light" style="height: 6px;">
                                <div class="progress-bar bg-primary" style="width: 91%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                <div class="card-body p-4 d-flex flex-column justify-content-center align-items-center text-center">
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle mb-3">
                        <i class="bi bi-robot fs-1"></i>
                    </div>
                    <h4 class="fw-black mb-1">AI Recommendation</h4>
                    <p class="text-muted small px-4">Based on predictive modeling, shifting 15% of cargo from Route B to Route A on Tuesdays will reduce overall network congestion by 8%.</p>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Tonnage Chart
            const ctx1 = document.getElementById('tonnageChart').getContext('2d');
            new Chart(ctx1, {
                type: 'bar',
                data: {
                    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    datasets: [{
                        label: 'Actual Tonnage',
                        data: [450, 520, 480, 500, 590, 620, 580],
                        backgroundColor: '#3b82f6',
                        borderRadius: 6
                    }, {
                        label: 'Target Tonnage',
                        data: [500, 500, 500, 500, 600, 600, 600],
                        backgroundColor: '#e2e8f0',
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { border: { display: false }, grid: { borderDash: [2, 4], color: '#f1f5f9' } },
                        x: { border: { display: false }, grid: { display: false } }
                    },
                    plugins: { legend: { position: 'top', align: 'end', labels: { boxWidth: 10, usePointStyle: true } } }
                }
            });

            // Allocation Chart
            const ctx2 = document.getElementById('allocationChart').getContext('2d');
            new Chart(ctx2, {
                type: 'doughnut',
                data: {
                    labels: ['In Transit', 'Loading', 'Maintenance', 'Idle'],
                    datasets: [{
                        data: [65, 20, 10, 5],
                        backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#ef4444'],
                        borderWidth: 0,
                        cutout: '75%'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom', labels: { padding: 20, usePointStyle: true, boxWidth: 8 } } }
                }
            });
        });
    </script>
    @endpush
</x-app-layout>
