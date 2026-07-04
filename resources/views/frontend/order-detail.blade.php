@extends('layouts.app')

@section('title', 'Order Detail - AzazeL Warehouse')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-content">

                    <div class="heading-section text-center">
                        <h4><em>Order</em> Detail</h4>
                    </div>

                    @if ($order)
                        <div class="row justify-content-center">
                            <div class="col-lg-8">
                                <div class="order-detail-card">

                                    {{-- Header --}}
                                    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                                        <div>
                                            <h5 class="mb-1" style="color:#fff;">{{ $order->order_number }}</h5>
                                            <small class="text-muted">
                                                <i class="fa fa-calendar me-1" aria-hidden="true"></i>
                                                {{ $order->created_at->locale('id')->isoFormat('D MMMM YYYY, HH:mm') }}
                                            </small>
                                        </div>
                                        <div class="d-flex gap-2 flex-wrap">
                                            <span
                                                class="badge-status {{ $order->status }}">{{ ucfirst($order->status) }}</span>
                                            <span
                                                class="badge-status {{ $order->payment_status }}">{{ ucfirst($order->payment_status) }}</span>
                                        </div>
                                    </div>

                                    <hr class="order-divider">

                                    {{-- Customer Info --}}
                                    <div class="mb-4">
                                        <h6 class="order-section-title">
                                            <i class="fa fa-user me-2" aria-hidden="true"></i>Customer Information
                                        </h6>
                                        <div class="row g-2">
                                            <div class="col-sm-6">
                                                <small class="text-muted d-block">Name</small>
                                                <span style="color:#fff;">{{ $order->customer_name }}</span>
                                            </div>
                                            <div class="col-sm-6">
                                                <small class="text-muted d-block">Email</small>
                                                <span style="color:#fff;">{{ $order->customer_email }}</span>
                                            </div>
                                            <div class="col-sm-6">
                                                <small class="text-muted d-block">Phone</small>
                                                <span style="color:#fff;">{{ $order->customer_phone }}</span>
                                            </div>
                                            <div class="col-sm-6">
                                                <small class="text-muted d-block">Payment Method</small>
                                                <span
                                                    style="color:#fff;">{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Shipping --}}
                                    <div class="mb-4">
                                        <h6 class="order-section-title">
                                            <i class="fa fa-map-marker-alt me-2" aria-hidden="true"></i>Shipping Address
                                        </h6>
                                        <p class="mb-1" style="color:#ccc;">{{ $order->shipping_address }}</p>
                                        <p class="mb-0" style="color:#ccc;">{{ $order->shipping_city }},
                                            {{ $order->shipping_postal_code }}</p>
                                    </div>

                                    <hr class="order-divider">

                                    {{-- Items --}}
                                    <div class="mb-4">
                                        <h6 class="order-section-title">
                                            <i class="fa fa-shopping-bag me-2" aria-hidden="true"></i>Order Items
                                        </h6>

                                        @if ($order->orderItems && $order->orderItems->count() > 0)
                                            @foreach ($order->orderItems as $item)
                                                <div class="order-item-row">
                                                    <div>
                                                        <span
                                                            style="color:#fff;">{{ $item->product->name ?? 'Product #' . $item->product_id }}</span>
                                                        <small class="d-block text-muted">&times;
                                                            {{ $item->quantity }}</small>
                                                    </div>
                                                    <span style="color:#ec6090;font-weight:600;">
                                                        Rp.
                                                        {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                                    </span>
                                                </div>
                                            @endforeach
                                        @else
                                            @php $items = is_string($order->items) ? json_decode($order->items, true) : $order->items; @endphp
                                            @if ($items)
                                                @foreach ($items as $item)
                                                    <div class="order-item-row">
                                                        <div>
                                                            <span style="color:#fff;">{{ $item['name'] }}</span>
                                                            <small class="d-block text-muted">&times;
                                                                {{ $item['quantity'] }}</small>
                                                        </div>
                                                        <span style="color:#ec6090;font-weight:600;">
                                                            Rp.
                                                            {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                                        </span>
                                                    </div>
                                                @endforeach
                                            @endif
                                        @endif
                                    </div>

                                    {{-- Total --}}
                                    <div class="order-total-row">
                                        <span>Total</span>
                                        <span style="color:#ec6090;">Rp.
                                            {{ number_format($order->total, 0, ',', '.') }}</span>
                                    </div>

                                    @if ($order->notes)
                                        <div class="order-notes mt-3">
                                            <small class="text-muted d-block mb-1">Notes</small>
                                            <span style="color:#ccc;">{{ $order->notes }}</span>
                                        </div>
                                    @endif

                                    {{-- Actions --}}
                                    <div class="mt-4 d-flex gap-3 flex-wrap">
                                        <a href="{{ route('track.order') }}" class="main-border-button d-inline-block">
                                            <i class="fa fa-search me-2" aria-hidden="true"></i>Track Order
                                        </a>
                                        <a href="{{ route('invoice', $order->id) }}" class="main-button d-inline-block">
                                            <i class="fa fa-file-pdf me-2" aria-hidden="true"></i>View Invoice
                                        </a>
                                    </div>

                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fa fa-search fa-4x text-muted mb-3 d-block" aria-hidden="true"></i>
                            <h4 style="color:#fff;">Order Not Found</h4>
                            <p class="text-muted">The order you're looking for doesn't exist.</p>
                            <a href="{{ route('track.order') }}" class="main-button d-inline-block mt-3">
                                <i class="fa fa-arrow-left me-2" aria-hidden="true"></i>Back to Track Order
                            </a>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
@endsection
