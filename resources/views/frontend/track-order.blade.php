@extends('layouts.app')

@section('title', 'Track Order - AzazeL Warehouse')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-content">

                    <section class="track-section products-section" aria-label="Track your order">

                        <div class="heading-section mb-2">
                            <h4><em>Track</em> Your Order</h4>
                        </div>
                        <p class="track-subtitle">Enter your order ID to check the status of your order</p>

                        {{-- Search Bar --}}
                        <form action="{{ route('track.order.search') }}" method="POST" aria-label="Order search"
                            id="trackForm">
                            @csrf
                            <div class="track-search-bar">
                                <input type="text" name="order_id" id="order_id"
                                    placeholder="Contoh: ORD-20260620-XXXXX"
                                    value="{{ old('order_id', isset($order) ? $order->order_number : (isset($orderId) ? $orderId : '')) }}"
                                    required>
                                <button type="submit" id="trackBtn">
                                    <i class="fa fa-search" id="trackIcon"></i>
                                    <span id="trackBtnText">Track Order</span>
                                </button>
                            </div>
                        </form>

                        <p class="track-hint">
                            <i class="fa fa-info-circle"></i>
                            Enter your order ID to check order status
                        </p>

                        {{-- Order Not Found --}}
                        @if (isset($notFound) && $notFound)
                            <div class="track-not-found slide-up">
                                <div class="track-not-found__icon">
                                    <i class="fa fa-exclamation"></i>
                                </div>
                                <h3><em>Order</em> Not Found</h3>
                                <p>We couldn't find any order with the ID:</p>
                                <div class="track-not-found__id">
                                    <i class="fa fa-hashtag"></i>
                                    {{ $orderId }}
                                </div>
                                <p class="track-not-found__sub">Please check your order ID and try again.</p>

                                <div class="track-not-found__suggestions">
                                    <p class="suggestions-title">
                                        <i class="fa fa-lightbulb"></i> Suggestions
                                    </p>
                                    <ul>
                                        <li><i class="fa fa-check-circle"></i> Make sure you entered the correct order ID
                                        </li>
                                        <li><i class="fa fa-check-circle"></i> Check your email for the order confirmation
                                        </li>
                                        <li><i class="fa fa-check-circle"></i> The order ID format is: ORD-YYYYMMDD-XXXXX
                                        </li>
                                        <li><i class="fa fa-check-circle"></i> Contact us if you need assistance</li>
                                    </ul>
                                </div>

                                <a href="{{ route('track.order') }}" class="track-try-again">
                                    <i class="fa fa-search"></i> Try Again
                                </a>
                            </div>
                        @endif

                        {{-- Order Found --}}
                        @if (isset($order) && $order)
                            <div class="track-card slide-up">

                                <div class="track-card__header">
                                    <div class="track-card__title">
                                        <span>Order </span>
                                        <strong>#{{ $order->order_number }}</strong>
                                    </div>
                                    <span class="badge-status {{ $order->status }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </div>

                                <div class="track-card__grid">
                                    <div class="track-card__cell">
                                        <span class="track-cell-label">Order Date</span>
                                        <span
                                            class="track-cell-value">{{ $order->created_at->locale('id')->isoFormat('dddd, D MMMM YYYY HH:mm') }}</span>
                                    </div>
                                    <div class="track-card__cell">
                                        <span class="track-cell-label">Total</span>
                                        <span class="track-cell-value text-pink">Rp.
                                            {{ number_format($order->total, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="track-card__cell">
                                        <span class="track-cell-label">Payment Status</span>
                                        <span class="track-cell-value">
                                            <span class="badge-status {{ $order->payment_status }}">
                                                {{ ucfirst($order->payment_status) }}
                                            </span>
                                        </span>
                                    </div>
                                    <div class="track-card__cell">
                                        <span class="track-cell-label">Method</span>
                                        <span
                                            class="track-cell-value">{{ ucfirst(str_replace('_', ' ', $order->payment_method ?? '-')) }}</span>
                                    </div>
                                </div>

                                <div class="track-card__items">
                                    <p class="track-card__items-title">
                                        <i class="fa fa-box-open"></i> Order Items
                                    </p>
                                    @if ($order->items)
                                        @php $items = json_decode($order->items, true); @endphp
                                        @foreach ($items as $item)
                                            <div class="track-card__item-row">
                                                <span>{{ $item['name'] ?? 'Product' }} &times;
                                                    {{ $item['quantity'] ?? 1 }}</span>
                                                <span class="text-pink">Rp.
                                                    {{ number_format(($item['price'] ?? 0) * ($item['quantity'] ?? 1), 0, ',', '.') }}</span>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>

                                <div class="track-card__actions">
                                    <a href="{{ route('invoice', $order->id) }}" class="btn-action btn-primary"
                                        target="_blank" rel="noopener">
                                        <i class="fa fa-file-alt"></i> View Invoice
                                    </a>
                                    <a href="{{ route('home') }}" class="btn-action btn-secondary">
                                        <i class="fa fa-home"></i> Back to Home
                                    </a>
                                </div>

                            </div>
                        @endif

                    </section>

                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.getElementById('trackForm').addEventListener('submit', function() {
                const btn = document.getElementById('trackBtn');
                const icon = document.getElementById('trackIcon');
                const text = document.getElementById('trackBtnText');
                btn.disabled = true;
                icon.className = 'fa fa-spinner fa-spin';
                text.textContent = 'Searching...';
            });
        </script>
    @endpush
@endsection
