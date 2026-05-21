<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time Slots - Maintenance Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { min-height: calc(100vh - 56px); background-color: #343a40; }
        .sidebar .nav-link { color: #fff; padding: 15px; }
        .sidebar .nav-link:hover { background-color: #495057; }
        .sidebar .nav-link.active { background-color: #0d6efd; }
        .main-content { padding: 20px; }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="fas fa-wrench me-2"></i>
                {{ $maintenanceCenter->name }}
            </a>
            <div class="d-flex align-items-center">
                <span class="text-light me-3">
                    <i class="fas fa-user me-1"></i>
                    {{ Auth::guard('maintenance')->user()->name }}
                </span>
                <form action="{{ route('maintenance.logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">
                        <i class="fas fa-sign-out-alt me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar p-0">
                <div class="nav flex-column">
                    <a href="{{ route('maintenance.dashboard') }}" class="nav-link">
                        <i class="fas fa-dashboard me-2"></i> Dashboard
                    </a>
                    <a href="{{ route('maintenance.time_slots') }}" class="nav-link active">
                        <i class="fas fa-clock me-2"></i> Time Slots
                    </a>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 main-content">
                <!-- Time Slots Section -->
                <div class="card">
                    <div class="card-header bg-white">
                        <h4 class="mb-0">
                            <i class="fas fa-clock me-2"></i>
                            Manage Time Slots
                        </h4>
                    </div>
                    <div class="card-body">
                        <!-- Add Time Slot Form -->
                        <form action="{{ route('maintenance.time_slots.store') }}" method="POST" class="mb-4">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="day" class="form-label">Day</label>
                                    <select name="day" id="day" class="form-select" required>
                                        <option value="">Select Day</option>
                                        @foreach($daysOfWeek as $day)
                                            @if(!$timeSlots->pluck('day')->contains($day))
                                                <option value="{{ $day }}">{{ $day }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                    @error('day')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-3">
                                    <label for="start_time" class="form-label">Start Time</label>
                                    <input type="time" name="start_time" id="start_time" class="form-control" required>
                                    @error('start_time')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-3">
                                    <label for="end_time" class="form-label">End Time</label>
                                    <input type="time" name="end_time" id="end_time" class="form-control" required>
                                    @error('end_time')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-plus me-1"></i> Add
                                    </button>
                                </div>
                            </div>
                        </form>

                        <!-- Time Slots Table -->
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th><i class="fas fa-calendar me-1"></i> Day</th>
                                        <th><i class="fas fa-clock me-1"></i> Start Time</th>
                                        <th><i class="fas fa-clock me-1"></i> End Time</th>
                                        <th><i class="fas fa-cog me-1"></i> Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($timeSlots as $slot)
                                        <tr>
                                            <td>{{ $slot->day }}</td>
                                            <td>{{ date('h:i A', strtotime($slot->start_time)) }}</td>
                                            <td>{{ date('h:i A', strtotime($slot->end_time)) }}</td>
<td>
    <form action="{{ route('maintenance.time_slots.destroy', $slot) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this time slot?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-outline-danger">
            <i class="fas fa-trash"></i> Delete
        </button>
    </form>
</td>
                                        </tr>

                                        <!-- Edit Modal -->
                                        <div class="modal fade" id="editModal{{ $slot->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">
                                                            <i class="fas fa-edit me-2"></i>
                                                            Edit Time Slot - {{ $slot->day }}
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <form action="{{ route('maintenance.time_slots.update', $slot) }}" method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                            <div class="mb-3">
                                                                <label for="start_time_{{ $slot->id }}" class="form-label">Start Time</label>
                                                                <input type="time" name="start_time" id="start_time_{{ $slot->id }}" class="form-control" value="{{ $slot->start_time }}" required>
                                                                @error('start_time')
                                                                    <div class="text-danger">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="end_time_{{ $slot->id }}" class="form-label">End Time</label>
                                                                <input type="time" name="end_time" id="end_time_{{ $slot->id }}" class="form-control" value="{{ $slot->end_time }}" required>
                                                                @error('end_time')
                                                                    <div class="text-danger">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                            <button type="submit" class="btn btn-primary">
                                                                <i class="fas fa-save me-1"></i> Save
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>