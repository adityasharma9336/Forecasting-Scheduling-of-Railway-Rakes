<x-app-layout>
    <div class="row g-4 mb-4 align-items-center fade-in-up">
        <div class="col-sm-8">
            <h1 class="display-6 fw-bold mb-1">Trains Management</h1>
            <p class="text-muted mb-0">Monitor active fleet and assign operational routes.</p>
        </div>
        <div class="col-sm-4 text-sm-end">
            <button class="btn btn-primary rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#createTrainModal">
                <i class="bi bi-plus-lg me-2"></i>Register Train
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill fs-5 me-3"></i>
                <div>{{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card table-card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Train Detail</th>
                            <th>Assigned Path</th>
                            <th>Driver</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($trains as $train)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 text-primary p-2 rounded-3 me-3">
                                        <i class="bi bi-train-front fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $train->train_number }}</div>
                                        <small class="text-muted">Cap: {{ $train->capacity }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($train->route)
                                    <div class="small fw-medium">{{ $train->route->originStation->name }} → {{ $train->route->destinationStation->name }}</div>
                                @else
                                    <span class="text-muted small">Unassigned</span>
                                @endif
                            </td>
                            <td><div class="text-muted small">{{ $train->driver_name ?: 'N/A' }}</div></td>
                            <td>
                                @if($train->status == 'running')
                                    <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3 py-2 border border-success border-opacity-10">Running</span>
                                @elseif($train->status == 'delayed')
                                    <span class="badge rounded-pill bg-danger bg-opacity-10 text-danger px-3 py-2 border border-danger border-opacity-10">Delayed</span>
                                @else
                                    <span class="badge rounded-pill bg-secondary bg-opacity-10 text-secondary px-3 py-2 border border-secondary border-opacity-10">{{ ucfirst($train->status) }}</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm rounded-3 shadow-sm border" data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4">
                                        <li>
                                            <button class="dropdown-item py-2" data-bs-toggle="modal" data-bs-target="#editTrainModal{{ $train->id }}">
                                                <i class="bi bi-pencil me-2 text-primary"></i> Edit Information
                                            </button>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('trains.destroy', $train) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button class="dropdown-item py-2 text-danger" onclick="return confirm('Archive this train?')">
                                                    <i class="bi bi-trash me-2"></i> Delete
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                                <!-- Edit Modal -->
                                <div class="modal fade text-start" id="editTrainModal{{ $train->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="{{ route('trains.update', $train) }}" method="POST" class="modal-content">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold">Update Train</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <div class="form-floating mb-3">
                                                    <input type="text" id="edit_train_number_{{ $train->id }}" name="train_number" class="form-control shadow-sm" value="{{ $train->train_number }}" placeholder="TR-99" required>
                                                    <label for="edit_train_number_{{ $train->id }}"><i class="bi bi-hash me-2 text-primary"></i>Train Number</label>
                                                </div>
                                                <div class="form-floating mb-3">
                                                    <select id="edit_route_id_{{ $train->id }}" name="route_id" class="form-select shadow-sm">
                                                        <option value="">Unassigned</option>
                                                        @foreach($routes as $route)
                                                            <option value="{{ $route->id }}" {{ $train->route_id == $route->id ? 'selected' : '' }}>
                                                                {{ $route->originStation->name }} → {{ $route->destinationStation->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <label for="edit_route_id_{{ $train->id }}"><i class="bi bi-geo-alt me-2 text-primary"></i>Assigned Route</label>
                                                </div>
                                                <div class="form-floating mb-3">
                                                    <input type="text" id="edit_driver_{{ $train->id }}" name="driver_name" class="form-control shadow-sm" value="{{ $train->driver_name }}" placeholder="Driver">
                                                    <label for="edit_driver_{{ $train->id }}"><i class="bi bi-person-badge me-2 text-primary"></i>Driver Name</label>
                                                </div>
                                                <div class="row g-3">
                                                    <div class="col-6">
                                                        <div class="form-floating">
                                                            <input type="number" id="edit_capacity_{{ $train->id }}" name="capacity" class="form-control shadow-sm" value="{{ $train->capacity }}" placeholder="500" required>
                                                            <label for="edit_capacity_{{ $train->id }}"><i class="bi bi-people me-2 text-primary"></i>Capacity</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-floating">
                                                            <select id="edit_status_{{ $train->id }}" name="status" class="form-select shadow-sm">
                                                                <option value="running" {{ $train->status == 'running' ? 'selected' : '' }}>Running</option>
                                                                <option value="delayed" {{ $train->status == 'delayed' ? 'selected' : '' }}>Delayed</option>
                                                                <option value="stopped" {{ $train->status == 'stopped' ? 'selected' : '' }}>Stopped</option>
                                                                <option value="maintenance" {{ $train->status == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                                            </select>
                                                            <label for="edit_status_{{ $train->id }}"><i class="bi bi-activity me-2 text-primary"></i>Status</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0 pb-4 pe-4">
                                                <button type="button" class="btn btn-light rounded-pill px-4 shadow-sm" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm"><i class="bi bi-check2-circle me-2"></i>Save Changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">No trains registered.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($trains->hasPages())
                <div class="p-4 border-top">{{ $trains->links() }}</div>
            @endif
        </div>
    </div>

    <!-- Create Modal -->
    <div class="modal fade" id="createTrainModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('trains.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Register New Train</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="form-floating mb-3">
                        <input type="text" id="create_train_number" name="train_number" class="form-control shadow-sm" placeholder="e.g. TR-99" required>
                        <label for="create_train_number"><i class="bi bi-hash me-2 text-primary"></i>Train Number</label>
                    </div>
                    <div class="form-floating mb-3">
                        <select id="create_route" name="route_id" class="form-select shadow-sm">
                            <option value="">Select Route</option>
                            @foreach($routes as $route)
                                <option value="{{ $route->id }}">{{ $route->originStation->name }} → {{ $route->destinationStation->name }}</option>
                            @endforeach
                        </select>
                        <label for="create_route"><i class="bi bi-geo-alt me-2 text-primary"></i>Assigned Route</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" id="create_driver" name="driver_name" class="form-control shadow-sm" placeholder="Optional">
                        <label for="create_driver"><i class="bi bi-person-badge me-2 text-primary"></i>Driver Name</label>
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="form-floating">
                                <input type="number" id="create_capacity" name="capacity" class="form-control shadow-sm" placeholder="500" required>
                                <label for="create_capacity"><i class="bi bi-people me-2 text-primary"></i>Capacity</label>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-floating">
                                <select id="create_status" name="status" class="form-select shadow-sm">
                                    <option value="stopped">Stopped</option>
                                    <option value="running">Running</option>
                                    <option value="delayed">Delayed</option>
                                    <option value="maintenance">Maintenance</option>
                                </select>
                                <label for="create_status"><i class="bi bi-activity me-2 text-primary"></i>Initial Status</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 pe-4">
                    <button type="button" class="btn btn-light rounded-pill px-4 shadow-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm"><i class="bi bi-plus-circle me-2"></i>Create Train</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
