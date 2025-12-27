@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4 fw-bold">My Orders</h2>
    
    @if($orders->count() > 0)
        <div class="row">
            @foreach($orders as $order)
                <div class="col-12 mb-4">
                    <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                            <div>
                                <span class="fw-bold">Order #{{ $order->id }}</span>
                                <span class="text-muted ms-2">{{ $order->created_at->format('M d, Y h:i A') }}</span>
                            </div>
                            <div>
                                @if($order->status == 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @elseif($order->status == 'completed')
                                    <span class="badge bg-success">Completed</span>
                                @elseif($order->status == 'cancelled')
                                    <span class="badge bg-danger">Cancelled</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($order->status) }}</span>
                                @endif
                                <span class="fw-bold ms-3">Rs. {{ number_format($order->total_price, 2) }}</span>
                            </div>
                        </div>
                        <div class="card-body bg-light">
                            <ul class="list-group list-group-flush rounded-3">
                                @foreach($order->items as $orderItem)
                                    <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent">
                                        <div class="d-flex align-items-center">
                                            @if($orderItem->item->image)
                                                <img src="{{ asset('storage/' . $orderItem->item->image) }}" class="rounded me-3" width="50" height="50" style="object-fit: cover">
                                            @else
                                                <div class="bg-secondary rounded me-3 d-flex align-items-center justify-content-center text-white" style="width: 50px; height: 50px;">
                                                    <i class="fas fa-utensils mb-0"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <h6 class="mb-0">{{ $orderItem->item->name }}</h6>
                                                <small class="text-muted">Qty: {{ $orderItem->quantity }}</small>
                                            </div>
                                        </div>
                                        <span>Rs. {{ number_format($orderItem->price * $orderItem->quantity, 2) }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-5">
            <i class="fas fa-receipt fa-4x text-muted mb-3 opacity-25"></i>
            <h4 class="text-muted">No past orders found.</h4>
            <a href="{{ route('home') }}" class="btn btn-primary mt-3 rounded-pill">Order Now</a>
        </div>
    @endif
</div>
@endsection
