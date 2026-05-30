<x-app-layout>
    <div class="row g-4 mb-4 align-items-center fade-in-up">
        <div class="col-sm-8">
            <h1 class="display-6 fw-bold mb-1">Rakes Inventory</h1>
            <p class="text-muted mb-0">Operational control of wagon units and maintenance tracking.</p>
        </div>
        <div class="col-sm-4 text-sm-end">
            <button class="btn btn-primary rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#createRakeModal">
                <i class="bi bi-plus-lg me-2"></i>New Rake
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

    <div class="row g-4">
        @forelse($rakes as $rake)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 bg-white hover-shadow transition">
                <div class="card-body p-4 relative">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-4 me-3">
                                <i class="bi bi-boxes fs-4"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold text-dark mb-0 tracking-tight">{{ $rake->rake_number }}</h5>
                                <div class="small fw-bold {{ $rake->is_available ? 'text-success' : 'text-muted' }}">
                                    <i class="bi bi-circle-fill me-1 tiny"></i> {{ $rake->is_available ? 'Available' : 'Reserved' }}
                                </div>
                            </div>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-light btn-sm rounded-circle shadow-sm border" data-bs-toggle="dropdown">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4">
                                <li>
                                    <button class="dropdown-item py-2" data-bs-toggle="modal" data-bs-target="#editRakeModal{{ $rake->id }}">
                                        <i class="bi bi-pencil me-2 text-primary"></i> Edit Rake
                                    </button>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('rakes.destroy', $rake) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="dropdown-item py-2 text-danger" onclick="return confirm('Archive this rake?')">
                                            <i class="bi bi-trash me-2"></i> Delete
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="row g-3 mb-3 border-top pt-3 mt-2">
                        <div class="col-6">
                            <div class="text-xs text-muted uppercase tracking-wider fw-bold mb-1">Capacity</div>
                            <div class="fw-bold text-dark"><i class="bi bi-box-seam me-1 text-primary"></i>{{ $rake->wagon_count }} Units</div>
                        </div>
                        <div class="col-6">
                            <div class="text-xs text-muted uppercase tracking-wider fw-bold mb-1">Health</div>
                            @if($rake->maintenance_status == 'good')
                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-10 rounded-pill px-2 py-1"><i class="bi bi-check2 me-1"></i>Good</span>
                            @elseif($rake->maintenance_status == 'needed')
                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-10 rounded-pill px-2 py-1"><i class="bi bi-exclamation-circle me-1"></i>Checkup</span>
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-10 rounded-pill px-2 py-1"><i class="bi bi-tools me-1"></i>Maintenance</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Edit Modal -->
            <div class="modal fade text-start" id="editRakeModal{{ $rake->id }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <form action="{{ route('rakes.update', $rake) }}" method="POST" class="modal-content border-0 shadow-lg rounded-4">
                        @csrf
                        @method('PUT')
                        <div class="modal-header border-0 p-4 pb-0">
                            <h5 class="modal-title fw-bold">Update Rake Info</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="form-floating mb-3">
                                <input type="text" id="edit_rake_num_{{ $rake->id }}" name="rake_number" class="form-control shadow-sm" value="{{ $rake->rake_number }}" placeholder="RK-77" required>
                                <label for="edit_rake_num_{{ $rake->id }}"><i class="bi bi-hash me-2 text-primary"></i>Rake Number</label>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <div class="form-floating">
                                        <input type="number" id="edit_rake_wagons_{{ $rake->id }}" name="wagon_count" class="form-control shadow-sm" value="{{ $rake->wagon_count }}" placeholder="20" required>
                                        <label for="edit_rake_wagons_{{ $rake->id }}"><i class="bi bi-box-seam me-2 text-primary"></i>Wagon Count</label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-floating">
                                        <select id="edit_rake_health_{{ $rake->id }}" name="maintenance_status" class="form-select shadow-sm">
                                            <option value="good" {{ $rake->maintenance_status == 'good' ? 'selected' : '' }}>Good</option>
                                            <option value="needed" {{ $rake->maintenance_status == 'needed' ? 'selected' : '' }}>Needed</option>
                                            <option value="under_maintenance" {{ $rake->maintenance_status == 'under_maintenance' ? 'selected' : '' }}>In Workshop</option>
                                        </select>
                                        <label for="edit_rake_health_{{ $rake->id }}"><i class="bi bi-heart-pulse me-2 text-primary"></i>Health Status</label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-floating mb-3">
                                <select id="edit_rake_hub_{{ $rake->id }}" name="current_location_id" class="form-select shadow-sm">
                                    <option value="">In Transit</option>
                                    @foreach($stations as $station)
                                        <option value="{{ $station->id }}" {{ $rake->current_location_id == $station->id ? 'selected' : '' }}>
                                            {{ $station->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <label for="edit_rake_hub_{{ $rake->id }}"><i class="bi bi-building me-2 text-primary"></i>Current Hub</label>
                            </div>
                            <div class="form-floating mb-2">
                                <select id="edit_rake_avail_{{ $rake->id }}" name="is_available" class="form-select shadow-sm">
                                    <option value="1" {{ $rake->is_available ? 'selected' : '' }}>Available</option>
                                    <option value="0" {{ !$rake->is_available ? 'selected' : '' }}>Not Available</option>
                                </select>
                                <label for="edit_rake_avail_{{ $rake->id }}"><i class="bi bi-check-circle me-2 text-primary"></i>Availability</label>
                            </div>
                        </div>
                        <div class="modal-footer border-0 p-4 pt-0">
                            <button type="button" class="btn btn-light rounded-pill px-4 shadow-sm fw-bold" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold"><i class="bi bi-check2-circle me-2"></i>Update Rake</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 py-5 text-center bg-white rounded-4 shadow-sm">
            <i class="bi bi-boxes fs-1 text-muted opacity-50 mb-3"></i>
            <p class="mb-0 text-muted fw-bold">No rakes actively deployed in network.</p>
        </div>
        @endforelse
    </div>
    
    @if($rakes->hasPages())
        <div class="p-4 mt-3">{{ $rakes->links() }}</div>
    @endif

    <!-- Create Modal -->
    <div class="modal fade" id="createRakeModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('rakes.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Register Rake Unit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="form-floating mb-3">
                        <input type="text" id="create_rake_num" name="rake_number" class="form-control shadow-sm" placeholder="e.g. RK-77" required>
                        <label for="create_rake_num"><i class="bi bi-hash me-2 text-primary"></i>Rake Number</label>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <div class="form-floating">
                                <input type="number" id="create_rake_wagons" name="wagon_count" class="form-control shadow-sm" placeholder="20" required>
                                <label for="create_rake_wagons"><i class="bi bi-box-seam me-2 text-primary"></i>Wagons</label>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-floating">
                                <select id="create_rake_health" name="maintenance_status" class="form-select shadow-sm">
                                    <option value="good">Good</option>
                                    <option value="needed">Checkup</option>
                                    <option value="under_maintenance">Workshop</option>
                                </select>
                                <label for="create_rake_health"><i class="bi bi-heart-pulse me-2 text-primary"></i>Health</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-floating mb-3">
                        <select id="create_rake_hub" name="current_location_id" class="form-select shadow-sm">
                            <option value="">Select Station</option>
                            @foreach($stations as $station)
                                <option value="{{ $station->id }}">{{ $station->name }}</option>
                            @endforeach
                        </select>
                        <label for="create_rake_hub"><i class="bi bi-building me-2 text-primary"></i>Station Hub</label>
                    </div>
                    <div class="form-floating mb-2">
                        <select id="create_rake_avail" name="is_available" class="form-select shadow-sm">
                            <option value="1">Available</option>
                            <option value="0">Reserved</option>
                        </select>
                        <label for="create_rake_avail"><i class="bi bi-check-circle me-2 text-primary"></i>Operational Status</label>
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 pe-4">
                    <button type="button" class="btn btn-light rounded-pill px-4 shadow-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm"><i class="bi bi-plus-circle me-2"></i>Create Rake</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
