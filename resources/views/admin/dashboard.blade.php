@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Welcome Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="welcome-card bg-gradient-primary text-white rounded-3 shadow-lg p-4 animate__animated animate__fadeInDown">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="mb-1">
                            <i class="fas fa-crown me-2"></i>Welcome back, {{ auth()->user()->name }}!
                        </h2>
                        <p class="mb-0 opacity-75">Manage your canteen operations efficiently</p>
                    </div>
                    <div class="text-end">
                        <div class="stats-badge">
                            <i class="fas fa-calendar-day fa-2x mb-2"></i>
                            <div>{{ now()->format('l, F j, Y') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Row -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card bg-gradient-success text-white rounded-3 shadow-lg p-4 animate__animated animate__fadeInUp">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-1">{{ \App\Models\Category::count() }}</h3>
                        <p class="mb-0 opacity-75">Total Categories</p>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-tags fa-3x opacity-50"></i>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 4px;">
                    <div class="progress-bar bg-white" style="width: 100%"></div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card bg-gradient-info text-white rounded-3 shadow-lg p-4 animate__animated animate__fadeInUp animate__delay-1s">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-1">{{ \App\Models\Item::count() }}</h3>
                        <p class="mb-0 opacity-75">Total Menu Items</p>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-utensils fa-3x opacity-50"></i>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 4px;">
                    <div class="progress-bar bg-white" style="width: 100%"></div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card bg-gradient-warning text-white rounded-3 shadow-lg p-4 animate__animated animate__fadeInUp animate__delay-2s">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-1">{{ \App\Models\Item::where('is_available', true)->count() }}</h3>
                        <p class="mb-0 opacity-75">Available Items</p>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-check-circle fa-3x opacity-50"></i>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 4px;">
                    <div class="progress-bar bg-white" style="width: {{ \App\Models\Item::count() > 0 ? (\App\Models\Item::where('is_available', true)->count() / \App\Models\Item::count()) * 100 : 0 }}%"></div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card bg-gradient-danger text-white rounded-3 shadow-lg p-4 animate__animated animate__fadeInUp animate__delay-3s">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-1">Rs. {{ number_format(\App\Models\Item::avg('price'), 0) }}</h3>
                        <p class="mb-0 opacity-75">Average Price</p>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-rupee-sign fa-3x opacity-50"></i>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 4px;">
                    <div class="progress-bar bg-white" style="width: 100%"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- User Approvals Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-lg border-0 animate__animated animate__fadeInUp animate__delay-4s">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-users-cog me-2"></i>User Management
                    </h5>
                </div>
                <div class="card-body">
                    @if($users->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Email Verified</th>
                                        <th>Status</th>
                                        <th>Registered At</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $user)
                                        <tr>
                                            <td>{{ $user->name }}</td>
                                            <td>{{ $user->email }}</td>
                                            <td>
                                                @if($user->hasVerifiedEmail())
                                                    <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Verified</span>
                                                @else
                                                    <span class="badge bg-warning text-dark"><i class="fas fa-exclamation-triangle me-1"></i>Not Verified</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($user->approved)
                                                    <span class="badge bg-success">Approved</span>
                                                @else
                                                    <span class="badge bg-danger">Not Approved</span>
                                                @endif
                                            </td>
                                            <td>{{ $user->created_at->format('M d, Y H:i') }}</td>
                                            <td class="text-center">
                                                @if(!$user->approved)
                                                    <form action="{{ route('admin.users.approve', $user) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-success btn-sm" data-bs-toggle="tooltip" title="Approve User">
                                                            <i class="fas fa-check me-1"></i> Approve
                                                        </button>
                                                    </form>
                                                @else
                                                    <form action="{{ route('admin.users.disapprove', $user) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-danger btn-sm" data-bs-toggle="tooltip" title="Disapprove User">
                                                            <i class="fas fa-times me-1"></i> Disapprove
                                                        </button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted mb-0">No users found.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Management Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-lg border-0 animate__animated animate__fadeInUp animate__delay-4s">
                <div class="card-header bg-dark text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-cogs me-2"></i>Management Controls
                    </h4>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <!-- Categories Management -->
                        <div class="col-lg-6">
                            <div class="action-card bg-light rounded-3 p-4 text-center hover-scale">
                                <div class="action-icon mb-3">
                                    <i class="fas fa-tags fa-4x text-primary"></i>
                                </div>
                                <h5 class="mb-3">Category Management</h5>
                                <p class="text-muted mb-4">Create, edit, and organize food categories</p>
                                <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                                    <a href="{{ route('admin.categories.index') }}" class="btn btn-primary btn-lg me-md-2">
                                        <i class="fas fa-list me-2"></i>View Categories
                                    </a>
                                    <a href="{{ route('admin.categories.create') }}" class="btn btn-outline-primary btn-lg">
                                        <i class="fas fa-plus me-2"></i>Add Category
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Items Management -->
                        <div class="col-lg-6">
                            <div class="action-card bg-light rounded-3 p-4 text-center hover-scale">
                                <div class="action-icon mb-3">
                                    <i class="fas fa-utensils fa-4x text-success"></i>
                                </div>
                                <h5 class="mb-3">Menu Items Management</h5>
                                <p class="text-muted mb-4">Manage your daily menu items and pricing</p>
                                <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                                    <a href="{{ route('admin.items.index') }}" class="btn btn-success btn-lg me-md-2">
                                        <i class="fas fa-list me-2"></i>View Items
                                    </a>
                                    <a href="{{ route('admin.items.create') }}" class="btn btn-outline-success btn-lg">
                                        <i class="fas fa-plus me-2"></i>Add Item
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity / Quick Actions -->
    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card shadow-lg border-0 animate__animated animate__fadeInUp animate__delay-5s">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-clock me-2"></i>Recent Activity
                    </h5>
                </div>
                <div class="card-body">
                    <div class="activity-item d-flex align-items-center p-3 border-bottom">
                        <div class="activity-icon bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="fas fa-plus"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1">System Initialized</h6>
                            <small class="text-muted">Admin panel is ready for use</small>
                        </div>
                        <small class="text-muted">{{ now()->format('H:i') }}</small>
                    </div>
                    <div class="activity-item d-flex align-items-center p-3">
                        <div class="activity-icon bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1">Admin Login</h6>
                            <small class="text-muted">You logged in successfully</small>
                        </div>
                        <small class="text-muted">{{ now()->format('H:i') }}</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="card shadow-lg border-0 animate__animated animate__fadeInUp animate__delay-6s">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">
                        <i class="fas fa-lightbulb me-2"></i>Quick Tips
                    </h5>
                </div>
                <div class="card-body">
                    <div class="tip-item mb-3">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        <small>Keep categories organized for better user experience</small>
                    </div>
                    <div class="tip-item mb-3">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        <small>Update item availability daily</small>
                    </div>
                    <div class="tip-item mb-3">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        <small>Add high-quality images for better appeal</small>
                    </div>
                    <div class="tip-item">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        <small>Monitor pricing for profitability</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.bg-gradient-success {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
}

.bg-gradient-info {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.bg-gradient-warning {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

.bg-gradient-danger {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
}

.welcome-card {
    position: relative;
    overflow: hidden;
}

.welcome-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.1'%3E%3Ccircle cx='30' cy='30' r='4'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
}

.stats-badge {
    text-align: center;
    opacity: 0.9;
}

.stat-card {
    position: relative;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2) !important;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    transform: scale(0);
    transition: transform 0.5s ease;
}

.stat-card:hover::before {
    transform: scale(3);
}

.stat-icon {
    transition: transform 0.3s ease;
}

.stat-card:hover .stat-icon {
    transform: scale(1.1);
}

.action-card {
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.hover-scale:hover {
    transform: scale(1.02);
    border-color: #dee2e6;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

.action-icon {
    transition: transform 0.3s ease;
}

.action-card:hover .action-icon {
    transform: scale(1.1);
}

.activity-item:hover {
    background-color: #f8f9fa;
    border-radius: 0.5rem;
    margin: -0.5rem;
    padding: 1rem;
    transition: all 0.3s ease;
}

.activity-icon {
    transition: all 0.3s ease;
}

.activity-item:hover .activity-icon {
    transform: scale(1.1);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

.card {
    border-radius: 1rem;
    border: none;
}

.card-header {
    border-radius: 1rem 1rem 0 0 !important;
    border: none;
    font-weight: 600;
}

.btn {
    border-radius: 0.5rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

.progress {
    border-radius: 2px;
}

@media (max-width: 768px) {
    .welcome-card {
        text-align: center;
    }

    .stats-badge {
        margin-top: 1rem;
    }

    .action-card {
        margin-bottom: 1rem;
    }
}
</style>
@endsection
