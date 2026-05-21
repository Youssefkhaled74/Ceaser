<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance Center Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            min-height: calc(100vh - 56px);
            background-color: #343a40;
        }
        .sidebar .nav-link {
            color: #fff;
            padding: 15px;
        }
        .sidebar .nav-link:hover {
            background-color: #495057;
        }
        .sidebar .nav-link.active {
            background-color: #0d6efd;
        }
        .main-content {
            padding: 20px;
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.85em;
        }
        .status-pending { background-color: #ffc107; color: #000; }
        .status-approved { background-color: #198754; color: #fff; }
        .status-rejected { background-color: #dc3545; color: #fff; }
        .user-link {
            color: #0d6efd;
            text-decoration: none;
            font-weight: 500;
        }
        .user-link:hover {
            text-decoration: underline;
        }
        .stats-card {
            transition: transform 0.2s;
        }
        .stats-card:hover {
            transform: translateY(-5px);
        }
        .table th, .table td {
            vertical-align: middle;
        }
        .modal-header {
            background-color: #f8f9fa;
        }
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
                    <a href="#" class="nav-link active">
                        <i class="fas fa-dashboard me-2"></i> Dashboard
                    </a>
					<a href="{{ route('maintenance.time_slots') }}" class="nav-link">
            <i class="fas fa-clock me-2"></i> Time Slots
        </a>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 main-content">
                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card bg-primary text-white stats-card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="fas fa-clock me-2"></i>
                                    Total Requests
                                </h5>
                                <h3>{{ $userRequests->count() }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-success text-white stats-card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="fas fa-users me-2"></i>
                                    Total Users
                                </h5>
                                <h3>{{ $userRequests->unique('user_id')->count() }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-info text-white stats-card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="fas fa-calendar me-2"></i>
                                    Today's Requests
                                </h5>
                                <h3>{{ $userRequests->where('day', date('Y-m-d'))->count() }}</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Requests Table -->
                <div class="card">
                    <div class="card-header bg-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">
                                <i class="fas fa-list me-2"></i>
                                User Requests
                            </h4>
                            <div class="d-flex gap-2">
                                <input type="text" class="form-control form-control-sm" placeholder="Search requests...">
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th><i class="fas fa-user me-1"></i> User</th>
                                        <th><i class="fas fa-calendar me-1"></i> Day</th>
                                        <th><i class="fas fa-clock me-1"></i> Time</th>
                                        <th><i class="fas fa-info-circle me-1"></i> Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($userRequests as $request)
                                        <tr>
                                            <td>
                                                <a href="#" class="user-link" data-bs-toggle="modal" data-bs-target="#userModal{{ $request->user->id }}">
                                                    <i class="fas fa-user-circle me-1"></i>
                                                    {{ $request->user->name }}
                                                </a>
                                            </td>
                                            <td>
                                                @if($request->day)
                                                    {{ date('M d, Y', strtotime($request->day)) }}
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <td>
                                                @if($request->time)
                                                    {{ date('h:i A', strtotime($request->time)) }}
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <td>
                                                <span class="status-badge status-{{ strtolower($request->status ?? 'pending') }}">
                                                    {{ ucfirst($request->status ?? 'pending') }}
                                                </span>
                                            </td>
                                        </tr>

                                        <!-- User Details Modal -->
                                        <div class="modal fade" id="userModal{{ $request->user->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">
                                                            <i class="fas fa-user-circle me-2"></i>
                                                            User Details
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row mb-3">
                                                            <div class="col-4 fw-bold">Name:</div>
                                                            <div class="col-8">{{ $request->user->name }}</div>
                                                        </div>
                                                        <div class="row mb-3">
                                                            <div class="col-4 fw-bold">Email:</div>
                                                            <div class="col-8">{{ $request->user->email }}</div>
                                                        </div>
                                                        <div class="row mb-3">
                                                            <div class="col-4 fw-bold">Phone:</div>
                                                            <div class="col-8">{{ $request->user->phone ?? 'N/A' }}</div>
                                                        </div>
                                                        <div class="row mb-3">
                                                            <div class="col-4 fw-bold">Request Date:</div>
                                                            <div class="col-8">
                                                                @if($request->created_at)
                                                                    {{ $request->created_at->format('M d, Y h:i A') }}
                                                                @else
                                                                    N/A
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-end mt-3">
                            {{ $userRequests->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>