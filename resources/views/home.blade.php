@extends('layouts.app')

@section('content')

<div class="container-fluid p-0">
    <!-- Hero Section -->
    <div class="hero-section text-center text-white d-flex align-items-center justify-content-center mb-5" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://source.unsplash.com/1600x900/?restaurant,food'); height: 400px; background-size: cover; background-position: center;">
        <div class="animate__animated animate__fadeInUp">
            <h1 class="display-3 fw-bold mb-3">Delicious Food, Delivered To You</h1>
            <p class="lead mb-4">Order your favorite meals from the canteen with just a click.</p>
            <a href="#menu" class="btn btn-warning btn-lg rounded-pill px-5 fw-bold shadow-lg hover-scale">View Menu</a>
        </div>
    </div>

    <div class="container pb-5" id="menu">
        <!-- Categories -->
        <div class="row mb-5 justify-content-center">
            <div class="col-md-10 text-center">
                <div class="btn-group shadow-sm p-1 bg-white rounded-pill" role="group">
                    <button type="button" class="btn btn-light rounded-pill px-4 active fw-bold category-filter" data-filter="all">All</button>
                    @foreach($categories as $category)
                        <button type="button" class="btn btn-light rounded-pill px-4 category-filter" data-filter="{{ $category->id }}">{{ $category->name }}</button>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Menu Grid -->
        <div class="row g-4">
            @forelse($items as $item)
                <div class="col-md-6 col-lg-4 col-xl-3 item-card" data-category="{{ $item->category_id }}">
                    <div class="card h-100 border-0 shadow-lg hover-lift overflow-hidden" style="border-radius: 20px;">
                        <div class="position-relative">
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" class="card-img-top" alt="{{ $item->name }}" style="height: 250px; object-fit: cover;">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center" style="height: 250px;">
                                    <i class="fas fa-utensils fa-4x text-muted opacity-25"></i>
                                </div>
                            @endif
                            <div class="price-tag position-absolute top-0 end-0 m-3 bg-white text-dark fw-bold px-3 py-1 rounded-pill shadow-sm">
                                Rs. {{ number_format($item->price, 0) }}
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold mb-2">{{ $item->name }}</h5>
                            <p class="card-text text-muted small mb-3">{{ Str::limit($item->description, 80) }}</p>
                            <div class="d-grid">
                                <button class="btn btn-primary rounded-pill add-to-cart hover-scale" 
                                    data-id="{{ $item->id }}" 
                                    data-name="{{ $item->name }}" 
                                    data-price="{{ $item->price }}">
                                    <i class="fas fa-plus me-2"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="text-muted">
                        <i class="fas fa-search fa-3x mb-3 opacity-25"></i>
                        <h5>No items found.</h5>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Floating Cart Button -->
<button class="btn btn-dark position-fixed bottom-0 end-0 m-4 rounded-circle shadow-lg d-flex align-items-center justify-content-center ripple" style="width: 70px; height: 70px; z-index: 1000;" data-bs-toggle="modal" data-bs-target="#cartModal">
    <i class="fas fa-shopping-cart fa-lg"></i>
    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cart-count" style="display: none;">
        0
    </span>
</button>

<!-- Cart Modal -->
<div class="modal fade" id="cartModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Your Cart</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div id="cart-items" class="mb-3">
                    <div class="text-center text-muted py-4">Your cart is empty</div>
                </div>
                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                    <span class="fw-bold h5 mb-0">Total</span>
                    <span class="fw-bold h5 text-primary mb-0" id="cart-total">Rs. 0</span>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0 pb-4 px-4">
                <button type="button" class="btn btn-light rounded-pill w-100 mb-2" data-bs-dismiss="modal">Continue Shopping</button>
                <button type="button" class="btn btn-success rounded-pill w-100" id="checkout-btn" disabled>
                    Checkout <i class="fas fa-arrow-right ms-2"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.hover-lift:hover { transform: translateY(-10px); }
.hover-scale:hover { transform: scale(1.05); }
.ripple { animation: ripple 1s linear infinite; }
@keyframes ripple { 0% { box-shadow: 0 0 0 0 rgba(0,0,0, 0.2); } 100% { box-shadow: 0 0 0 20px rgba(0,0,0, 0); } }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let cart = [];
    const cartCountEl = document.getElementById('cart-count');
    const cartItemsEl = document.getElementById('cart-items');
    const cartTotalEl = document.getElementById('cart-total');
    const checkoutBtn = document.getElementById('checkout-btn');

    // Use SweetAlert2 for Toast if available, else fallback
    const showToast = (message) => {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                toast: true,
                position: 'bottom-end',
                icon: 'success',
                title: message,
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        } else {
            alert(message);
        }
    };

    function updateCartUI() {
        cartCountEl.textContent = cart.reduce((acc, item) => acc + item.quantity, 0);
        cartCountEl.style.display = cart.length > 0 ? 'block' : 'none';
        
        if (cart.length === 0) {
            cartItemsEl.innerHTML = '<div class="text-center text-muted py-4">Your cart is empty</div>';
            checkoutBtn.disabled = true;
            cartTotalEl.textContent = 'Rs. 0';
            return;
        }

        checkoutBtn.disabled = false;
        cartItemsEl.innerHTML = '';
        let total = 0;

        cart.forEach((item, index) => {
            total += item.price * item.quantity;
            cartItemsEl.innerHTML += `
                <div class="d-flex justify-content-between align-items-center mb-3 anim-item">
                    <div>
                        <h6 class="mb-0 fw-bold">${item.name}</h6>
                        <small class="text-muted">Rs. ${item.price} x ${item.quantity}</small>
                    </div>
                    <div class="d-flex align-items-center">
                        <span class="fw-bold me-3">Rs. ${item.price * item.quantity}</span>
                        <button class="btn btn-sm btn-outline-danger remove-item" data-index="${index}"><i class="fas fa-trash"></i></button>
                    </div>
                </div>
            `;
        });

        cartTotalEl.textContent = 'Rs. ' + total.toLocaleString();

        document.querySelectorAll('.remove-item').forEach(btn => {
            btn.addEventListener('click', function() {
                const index = this.dataset.index;
                cart.splice(index, 1);
                updateCartUI();
            });
        });
    }

    document.querySelectorAll('.add-to-cart').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const name = this.dataset.name;
            const price = parseFloat(this.dataset.price);

            const existingItem = cart.find(item => item.id === id);
            if (existingItem) {
                existingItem.quantity++;
            } else {
                cart.push({ id, name, price, quantity: 1 });
            }

            updateCartUI();
            showToast('Item added to cart!');
        });
    });

    checkoutBtn.addEventListener('click', function() {
        this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
        this.disabled = true;

        fetch('{{ route("orders.store") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ items: cart })
        })
        .then(async response => {
            const isJson = response.headers.get('content-type')?.includes('application/json');
            const data = isJson ? await response.json() : null;

            if (!response.ok) {
                // Get error message from JSON or fallback to status text
                const error = (data && data.message) || response.statusText;
                throw new Error(error);
            }

            if (data && data.success) {
                cart = [];
                updateCartUI();
                // Close Modal Safely
                const modalEl = document.getElementById('cartModal');
                if (typeof bootstrap !== 'undefined') {
                    const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                    modal.hide();
                } else {
                    // Fallback if bootstrap is still missing (shouldn't happen with CDN)
                    modalEl.classList.remove('show');
                    modalEl.style.display = 'none';
                    document.body.classList.remove('modal-open');
                    const backdrop = document.querySelector('.modal-backdrop');
                    if (backdrop) backdrop.remove();
                }
                
                // Success - Redirect to Bill
                Swal.fire({
                    icon: 'success',
                    title: 'Order Placed!',
                    text: 'Redirecting to your bill...',
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = '/orders/' + data.order_id;
                });
            } else {
                throw new Error(data.message || 'Unknown error occurred');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire('Error', error.message, 'error');
        })
        .finally(() => {
            this.innerHTML = 'Checkout <i class="fas fa-arrow-right ms-2"></i>';
            if (cart.length > 0) this.disabled = false;
        });
    });

    // Simple Filter (UI only)
    document.querySelectorAll('.category-filter').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.category-filter').forEach(b => b.classList.remove('active', 'btn-light'));
            document.querySelectorAll('.category-filter').forEach(b => b.classList.add('btn-light'));
            this.classList.remove('btn-light');
            this.classList.add('active', 'btn-white'); // Highlight active

            const filter = this.dataset.filter;
            document.querySelectorAll('.item-card').forEach(card => {
                if (filter === 'all' || card.dataset.category === filter) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
});
</script>
@endsection
