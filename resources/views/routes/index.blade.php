<x-app-layout>
    <div class="row g-4 mb-4 align-items-center fade-in-up">
        <div class="col-sm-8">
            <h1 class="display-6 fw-bold mb-1">Network Paths</h1>
            <p class="text-muted mb-0">Define and monitor railway routes across the network.</p>
        </div>
        <div class="col-sm-4 text-sm-end">
            <button class="btn btn-primary rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#createRouteModal">
                <i class="bi bi-plus-lg me-2"></i>Map Route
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
                            <th class="ps-4">Origin Hub</th>
                            <th class="text-center">Connection</th>
                            <th>Destination Hub</th>
                            <th>Distance</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($routes as $route)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">{{ $route->originStation->name }}</div>
                                <small class="text-muted">{{ $route->originStation->location }}</small>
                            </td>
                            <td class="text-center"><i class="bi bi-arrow-right text-primary fs-5"></i></td>
                            <td>
                                <div class="fw-bold text-dark">{{ $route->destinationStation->name }}</div>
                                <small class="text-muted">{{ $route->destinationStation->location }}</small>
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $route->distance }} KM</span></td>
                            <td class="text-end pe-4">
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm rounded-3 shadow-sm border" data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4">
                                        <li>
                                            <button class="dropdown-item py-2" data-bs-toggle="modal" data-bs-target="#editRouteModal{{ $route->id }}">
                                                <i class="bi bi-pencil me-2 text-primary"></i> Edit Route
                                            </button>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('routes.destroy', $route) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button class="dropdown-item py-2 text-danger" onclick="return confirm('Archive this route?')">
                                                    <i class="bi bi-trash me-2"></i> Delete
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                                <!-- Edit Modal -->
                                <div class="modal fade text-start" id="editRouteModal{{ $route->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="{{ route('routes.update', $route) }}" method="POST" class="modal-content">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold">Update Route</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <div class="row g-3 mb-3">
                                                    <div class="col-6">
                                                        <div class="form-floating">
                                                            <select id="edit_route_origin_{{ $route->id }}" name="origin_station_id" class="form-select shadow-sm" required>
                                                                @foreach($stations as $station)
                                                                    <option value="{{ $station->id }}" {{ $route->origin_station_id == $station->id ? 'selected' : '' }}>{{ $station->name }}</option>
                                                                @endforeach
                                                            </select>
                                                            <label for="edit_route_origin_{{ $route->id }}"><i class="bi bi-geo me-2 text-primary"></i>Origin</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-floating">
                                                            <select id="edit_route_dest_{{ $route->id }}" name="destination_station_id" class="form-select shadow-sm" required>
                                                                @foreach($stations as $station)
                                                                    <option value="{{ $station->id }}" {{ $route->destination_station_id == $station->id ? 'selected' : '' }}>{{ $station->name }}</option>
                                                                @endforeach
                                                            </select>
                                                            <label for="edit_route_dest_{{ $route->id }}"><i class="bi bi-geo-fill me-2 text-primary"></i>Destination</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row g-3">
                                                    <div class="col-6">
                                                        <div class="form-floating">
                                                            <input type="number" step="0.01" id="edit_route_dist_{{ $route->id }}" name="distance" class="form-control shadow-sm" value="{{ $route->distance }}" placeholder="100" required>
                                                            <label for="edit_route_dist_{{ $route->id }}"><i class="bi bi-signpost-2 me-2 text-primary"></i>Distance (KM)</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-floating">
                                                            <input type="text" id="edit_route_dur_{{ $route->id }}" name="estimated_duration" class="form-control shadow-sm" value="{{ $route->estimated_duration }}" placeholder="12h 30m" required>
                                                            <label for="edit_route_dur_{{ $route->id }}"><i class="bi bi-stopwatch me-2 text-primary"></i>Duration</label>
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
                        <tr><td colspan="5" class="text-center py-5 text-muted">No routes found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($routes->hasPages())
                <div class="p-4 border-top">{{ $routes->links() }}</div>
            @endif
        </div>
    </div>

    <!-- Create Modal -->
    <div class="modal fade" id="createRouteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('routes.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Map New Route</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <div class="form-floating">
                                <select id="create_route_origin" name="origin_station_id" class="form-select shadow-sm" required>
                                    <option value="">Select</option>
                                    @foreach($stations as $station)
                                        <option value="{{ $station->id }}">{{ $station->name }}</option>
                                    @endforeach
                                </select>
                                <label for="create_route_origin"><i class="bi bi-geo me-2 text-primary"></i>Origin</label>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-floating">
                                <select id="create_route_dest" name="destination_station_id" class="form-select shadow-sm" required>
                                    <option value="">Select</option>
                                    @foreach($stations as $station)
                                        <option value="{{ $station->id }}">{{ $station->name }}</option>
                                    @endforeach
                                </select>
                                <label for="create_route_dest"><i class="bi bi-geo-fill me-2 text-primary"></i>Destination</label>
                            </div>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="form-floating">
                                <input type="number" step="0.01" id="create_route_dist" name="distance" class="form-control shadow-sm" placeholder="1200" required>
                                <label for="create_route_dist"><i class="bi bi-signpost-2 me-2 text-primary"></i>Distance (KM)</label>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-floating">
                                <input type="text" id="create_route_dur" name="estimated_duration" class="form-control shadow-sm" placeholder="12h 30m" required>
                                <label for="create_route_dur"><i class="bi bi-stopwatch me-2 text-primary"></i>Duration</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 pe-4">
                    <button type="button" class="btn btn-light rounded-pill px-4 shadow-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm"><i class="bi bi-plus-circle me-2"></i>Create Path</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
