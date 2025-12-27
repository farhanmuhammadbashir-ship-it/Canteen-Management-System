@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0" id="printableArea">
                <div class="card-header bg-dark text-white p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0 fw-bold">INVOICE</h4>
                        <small class="opacity-75">Order #{{ $order->id }}</small>
                    </div>
                    <div class="text-end">
                        <h5 class="mb-0">{{ config('app.name', 'Canteen') }}</h5>
                        <small>{{ now()->format('d M, Y') }}</small>
                    </div>
                </div>
                
                <div class="card-body p-5">
                    <!-- Customer Details -->
                    <div class="row mb-5">
                        <div class="col-sm-6">
                            <h6 class="mb-3 text-uppercase fw-bold text-muted small">Bill To:</h6>
                            <h5 class="fw-bold">{{ Auth::user()->name }}</h5>
                            <p class="text-muted mb-0">{{ Auth::user()->email }}</p>
                        </div>
                        <div class="col-sm-6 text-sm-end">
                            <h6 class="mb-3 text-uppercase fw-bold text-muted small">Status:</h6>
                            @if($order->status == 'pending')
                                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Pending Payment</span>
                            @else
                                <span class="badge bg-success px-3 py-2 rounded-pill">{{ ucfirst($order->status) }}</span>
                            @endif
                        </div>
                    </div>

                    <!-- Items Table -->
                    <div class="table-responsive mb-5">
                        <table class="table table-borderless">
                            <thead class="border-bottom">
                                <tr>
                                    <th class="ps-0" style="width: 50%">Item Description</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Price</th>
                                    <th class="text-end pe-0">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr>
                                        <td class="ps-0">
                                            <div class="fw-bold">{{ $item->item->name }}</div>
                                            <small class="text-muted">{{ Str::limit($item->item->description, 50) }}</small>
                                        </td>
                                        <td class="text-center align-middle">{{ $item->quantity }}</td>
                                        <td class="text-end align-middle">Rs. {{ number_format($item->price, 2) }}</td>
                                        <td class="text-end align-middle pe-0 fw-bold">Rs. {{ number_format($item->price * $item->quantity, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="border-top">
                                <tr>
                                    <td colspan="3" class="text-end pt-4 h5">Total Amount:</td>
                                    <td class="text-end pt-4 pe-0 h5 fw-bold text-primary">Rs. {{ number_format($order->total_price, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Footer -->
                    <div class="text-center text-muted border-top pt-4">
                        <p class="mb-0">Thank you for your order!</p>
                        <small>Please show this invoice at the counter.</small>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="text-center mt-4 d-print-none">
                <button onclick="window.print()" class="btn btn-dark rounded-pill px-4 me-2">
                    <i class="fas fa-print me-2"></i> Print Invoice
                </button>
                <a href="{{ route('home') }}" class="btn btn-outline-primary rounded-pill px-4">
                    <i class="fas fa-arrow-left me-2"></i> Back to Menu
                </a>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    body * { visibility: hidden; }
    #printableArea, #printableArea * { visibility: visible; }
    #printableArea { position: absolute; left: 0; top: 0; width: 100%; box-shadow: none !important; }
    .d-print-none { display: none !important; }
    header, footer, nav { display: none !important; }
}
</style>
@endsection
