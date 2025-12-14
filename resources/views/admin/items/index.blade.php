@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 text-dark mb-1 animate__animated animate__fadeInLeft">
                        <i class="fas fa-utensils text-success me-2"></i>Menu Items Management
                    </h1>
                    <p class="text-muted mb-0 animate__animated animate__fadeInLeft animate__delay-1s">
                        Manage your daily menu items, pricing, and availability
                    </p>
                </div>
                <div class="animate__animated animate__fadeInRight">
                    <a href="{{ route('admin.items.create') }}" class="btn btn-success btn-lg shadow-lg">
                        <i class="fas fa-plus me-2"></i>Add New Item
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card bg-gradient-primary text-white rounded-3 shadow-lg p-4 animate__animated animate__fadeInUp">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-1">{{ $items->total() }}</h4>
                        <p class="mb-0 opacity-75">Total Items</p>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-utensils fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card bg-gradient-success text-white rounded-3 shadow-lg p-4 animate__animated animate__fadeInUp animate__delay-1s">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-1">{{ $items->where('is_available', true)->count() }}</h4>
                        <p class="mb-0 opacity-75">Available</p>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-check-circle fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card bg-gradient-warning text-white rounded-3 shadow-lg p-4 animate__animated animate__fadeInUp animate__delay-2s">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-1">{{ $items->where('is_available', false)->count() }}</h4>
                        <p class="mb-0 opacity-75">Unavailable</p>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-times-circle fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card bg-gradient-info text-white rounded-3 shadow-lg p-4 animate__animated animate__fadeInUp animate__delay-3s">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-1">Rs. {{ $items->avg('price') ? number_format($items->avg('price'), 0) : '0' }}</h4>
                        <p class="mb-0 opacity-75">Avg Price</p>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-rupee-sign fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Items Grid -->
    <div class="row">
        @forelse($items as $item)
            <div class="col-xl-3 col-lg-4 col-md-6 mb-4 animate__animated animate__fadeInUp">
                <div class="item-card card h-100 shadow-sm border-0 hover-lift">
                    <div class="position-relative">
                        @if($item->image)
                            <img src="{{ Storage::url($item->image) }}" alt="{{ $item->name }}" class="card-img-top" style="height: 200px; object-fit: cover; border-radius: 1rem 1rem 0 0;">
                        @else
                            <div class="card-img-top bg-gradient-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px; border-radius: 1rem 1rem 0 0;">
                                <div class="text-center">
                                    <i class="fas fa-utensils fa-3x mb-2 opacity-50"></i>
                                    <h6>No Image</h6>
                                </div>
                            </div>
                        @endif

                        <!-- Price Badge -->
                        <div class="price-badge">
                            <span class="badge bg-danger fs-6 fw-bold">Rs. {{ number_format($item->price, 0) }}</span>
                        </div>

                        <!-- Availability Badge -->
                        <div class="availability-badge">
                            @if($item->is_available)
                                <span class="badge bg-success">
                                    <i class="fas fa-check-circle me-1"></i>Available
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    <i class="fas fa-times-circle me-1"></i>Sold Out
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold text-dark mb-2">{{ $item->name }}</h5>
                        <p class="card-text text-muted flex-grow-1 mb-3">{{ Str::limit($item->description ?? 'No description available.', 60) }}</p>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-info">
                                <i class="fas fa-tag me-1"></i>{{ $item->category->name ?? 'Uncategorized' }}
                            </span>
                            <small class="text-muted">
                                ID: {{ $item->id }}
                            </small>
                        </div>

                        <div class="action-buttons d-flex gap-2">
                            <a href="{{ route('admin.items.edit', $item) }}" class="btn btn-outline-primary btn-sm flex-fill">
                                <i class="fas fa-edit me-1"></i>Edit
                            </a>
                            <button type="button" onclick="confirmDelete('delete-item-form-{{ $item->id }}')"
                                    class="btn btn-outline-danger btn-sm flex-fill">
                                <i class="fas fa-trash me-1"></i>Delete
                            </button>
                        </div>

                        <!-- Hidden delete form -->
                        <form id="delete-item-form-{{ $item->id }}" action="{{ route('admin.items.destroy', $item) }}" method="POST" class="d-none">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="empty-state text-center py-5 bg-light rounded-3 border border-dashed animate__animated animate__fadeIn">
                    <div class="empty-state-icon mb-4">
                        <i class="fas fa-utensils fa-4x text-muted"></i>
                    </div>
                    <h4 class="text-muted mb-3">No Menu Items Found</h4>
                    <p class="text-muted mb-4">Start building your menu by adding your first item!</p>
                    <a href="{{ route('admin.items.create') }}" class="btn btn-success btn-lg">
                        <i class="fas fa-plus me-2"></i>Create Your First Item
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($items->hasPages())
        <div class="row mt-4">
            <div class="col-12">
                <div class="d-flex justify-content-center animate__animated animate__fadeInUp">
                    {{ $items->links() }}
                </div>
            </div>
        </div>
    @endif
</div>

<!-- SweetAlert2 for confirmations -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function confirmDelete(formId) {
    Swal.fire({
        title: 'Delete Menu Item?',
        text: "This action cannot be undone. The item will be permanently removed from your menu.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, Delete Item',
        cancelButtonText: 'Cancel',
        showClass: {
            popup: 'animate__animated animate__fadeInDown'
        },
        hideClass: {
            popup: 'animate__animated animate__fadeOutUp'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading
            Swal.fire({
                title: 'Deleting...',
                text: 'Please wait while we remove the item.',
                allowOutsideClick: false,
                showConfirmButton: false,
                willOpen: () => {
                    Swal.showLoading();
                }
            });

            document.getElementById(formId).submit();
        }
    });
}

// Add hover effects to cards
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.item-card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.classList.add('shadow-lg');
        });
        card.addEventListener('mouseleave', function() {
            this.classList.remove('shadow-lg');
        });
    });
});
</script>

<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.bg-gradient-success {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
}

.bg-gradient-warning {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

.bg-gradient-info {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.bg-gradient-secondary {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

.stat-card {
    position: relative;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
    border-radius: 1rem !important;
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

.item-card {
    border-radius: 1rem !important;
    transition: all 0.3s ease;
    overflow: hidden;
}

.hover-lift:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15) !important;
}

.price-badge {
    position: absolute;
    top: 15px;
    right: 15px;
}

.availability-badge {
    position: absolute;
    top: 15px;
    left: 15px;
}

.card-img-top {
    transition: transform 0.3s ease;
}

.item-card:hover .card-img-top {
    transform: scale(1.05);
}

.action-buttons .btn {
    transition: all 0.3s ease;
    border-radius: 0.5rem;
}

.action-buttons .btn:hover {
    transform: translateY(-2px);
}

.empty-state {
    border: 2px dashed #dee2e6 !important;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.empty-state-icon {
    opacity: 0.5;
}

.badge {
    font-weight: 600;
    border-radius: 20px;
    padding: 0.5rem 1rem;
}

.btn {
    border-radius: 0.5rem;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

@media (max-width: 768px) {
    .action-buttons {
        flex-direction: column;
    }

    .action-buttons .btn {
        margin-bottom: 0.5rem;
    }

    .stat-card {
        margin-bottom: 1rem;
    }
}
</style>
@endsection