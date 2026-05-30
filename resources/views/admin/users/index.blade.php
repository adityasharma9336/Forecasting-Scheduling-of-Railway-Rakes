<x-app-layout>
    <div class="row g-4 mb-4 align-items-center fade-in-up">
        <div class="col-sm-8">
            <h1 class="display-6 fw-bold mb-1">User Management</h1>
            <p class="text-muted mb-0">Manage platform access, roles, and permissions.</p>
        </div>
        <div class="col-sm-4 text-sm-end">
            <button class="btn btn-primary rounded-pill px-4 shadow-sm text-white fw-bold">
                <i class="bi bi-person-plus-fill me-2"></i>Add User
            </button>
        </div>
    </div>

    <div class="card table-card border-0 shadow-sm bg-white rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 text-xs text-muted font-bold uppercase tracking-wider py-4">User</th>
                        <th class="text-xs text-muted font-bold uppercase tracking-wider">Role</th>
                        <th class="text-xs text-muted font-bold uppercase tracking-wider">Status</th>
                        <th class="text-end pe-4 text-xs text-muted font-bold uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="hover:bg-gray-50">
                        <td class="ps-4 py-3">
                            <div class="d-flex align-items-center">
                                <img src="https://ui-avatars.com/api/?name=Admin+User&background=3b82f6&color=fff&rounded=true" width="36" class="me-3">
                                <div>
                                    <div class="fw-bold text-dark">System Administrator</div>
                                    <div class="small text-muted">admin@railpulse.ai</div>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-10 rounded-pill px-3 py-1">Admin</span></td>
                        <td><span class="fw-bold text-success small"><i class="bi bi-circle-fill me-1 tiny"></i> Active</span></td>
                        <td class="text-end pe-4">
                            <button class="btn btn-sm btn-light rounded-3 border"><i class="bi bi-three-dots"></i></button>
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="ps-4 py-3">
                            <div class="d-flex align-items-center">
                                <img src="https://ui-avatars.com/api/?name=Staff+Op&background=10b981&color=fff&rounded=true" width="36" class="me-3">
                                <div>
                                    <div class="fw-bold text-dark">Logistics Operator</div>
                                    <div class="small text-muted">operator@railpulse.ai</div>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-10 rounded-pill px-3 py-1">Staff</span></td>
                        <td><span class="fw-bold text-success small"><i class="bi bi-circle-fill me-1 tiny"></i> Active</span></td>
                        <td class="text-end pe-4">
                            <button class="btn btn-sm btn-light rounded-3 border"><i class="bi bi-three-dots"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
