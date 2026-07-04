@extends('layouts.admin')

@section('title', 'Order Detail — #' . $order->order_number)

@section('content')
    <div class="container-fluid px-4">

        {{-- Page header --}}
        <header class="d-flex justify-content-between align-items-center mt-4 mb-4 flex-wrap gap-2">
            <div>
                <h1 class="mb-1">Order Detail</h1>
                <nav aria-label="Breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.orders.index') }}">Orders</a></li>
                        <li class="breadcrumb-item active" aria-current="page">#{{ $order->order_number }}</li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.orders.print', $order) }}" class="btn btn-outline-secondary" target="_blank"
                    rel="noopener">
                    <i class="fas fa-print me-1" aria-hidden="true"></i> Print
                </a>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-1" aria-hidden="true"></i> Back
                </a>
            </div>
        </header>

        {{-- Flash messages --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2" aria-hidden="true"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2" aria-hidden="true"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row g-4">

            {{-- ===== LEFT COLUMN ===== --}}
            <div class="col-lg-8">

                {{-- Order Items --}}
                <article class="card mb-4">
                    <header class="card-header d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-box me-2" aria-hidden="true"></i>Order Items</span>
                        <span class="badge bg-primary">
                            {{ collect(json_decode($order->items ?? '[]', true))->sum('quantity') }} item(s)
                        </span>
                    </header>
                    <div class="card-body p-0">
                        @php $items = json_decode($order->items ?? '[]', true); @endphp
                        @if (count($items) > 0)
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Product</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-end">Price</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($items as $item)
                                        <tr>
                                            <td>
                                                <div class="fw-semibold">{{ $item['name'] ?? 'Product' }}</div>
                                            </td>
                                            <td class="text-center">{{ $item['quantity'] ?? 1 }}</td>
                                            <td class="text-end">Rp. {{ number_format($item['price'] ?? 0, 0, ',', '.') }}
                                            </td>
                                            <td class="text-end fw-bold">
                                                Rp.
                                                {{ number_format(($item['price'] ?? 0) * ($item['quantity'] ?? 1), 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-light">
                                    @if ($order->shipping_cost > 0)
                                        <tr>
                                            <td colspan="3" class="text-end text-muted">Shipping</td>
                                            <td class="text-end">Rp.
                                                {{ number_format($order->shipping_cost, 0, ',', '.') }}</td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <td colspan="3" class="text-end fw-bold">TOTAL</td>
                                        <td class="text-end fw-bold text-primary fs-5">
                                            Rp. {{ number_format($order->total, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        @else
                            <div class="text-center py-4 text-muted">
                                <i class="fas fa-box-open fa-2x mb-2 d-block" aria-hidden="true"></i>
                                No items found
                            </div>
                        @endif
                    </div>
                </article>

                {{-- Customer & Shipping Info --}}
                <article class="card mb-4">
                    <header class="card-header">
                        <i class="fas fa-user me-2" aria-hidden="true"></i>Customer & Shipping
                    </header>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-sm-6">
                                <h6 class="text-muted text-uppercase small fw-bold mb-3">Customer</h6>
                                <dl class="mb-0">
                                    <dt class="text-muted small">Name</dt>
                                    <dd class="fw-semibold">{{ $order->customer_name ?? 'Guest' }}</dd>
                                    <dt class="text-muted small">Email</dt>
                                    <dd>
                                        <a href="mailto:{{ $order->customer_email }}">
                                            {{ $order->customer_email ?? '-' }}
                                        </a>
                                    </dd>
                                    <dt class="text-muted small">Phone</dt>
                                    <dd>{{ $order->customer_phone ?? '-' }}</dd>
                                </dl>
                            </div>
                            <div class="col-sm-6">
                                <h6 class="text-muted text-uppercase small fw-bold mb-3">Shipping Address</h6>
                                <address class="mb-0">
                                    @if ($order->shipping_address)
                                        {{ $order->shipping_address }}<br>
                                    @endif
                                    @if ($order->shipping_city)
                                        {{ $order->shipping_city }}
                                        @if ($order->shipping_postal_code)
                                            {{ $order->shipping_postal_code }}
                                        @endif
                                    @endif
                                    @if (!$order->shipping_address && !$order->shipping_city)
                                        <span class="text-muted">-</span>
                                    @endif
                                </address>
                            </div>
                        </div>
                    </div>
                </article>

                {{-- Order Notes --}}
                @if ($order->notes)
                    <article class="card mb-4">
                        <header class="card-header">
                            <i class="fas fa-sticky-note me-2" aria-hidden="true"></i>Order Notes
                        </header>
                        <div class="card-body">
                            <p class="mb-0">{{ $order->notes }}</p>
                        </div>
                    </article>
                @endif

            </div>

            {{-- ===== RIGHT COLUMN ===== --}}
            <aside class="col-lg-4">

                {{-- Order Summary Card --}}
                <div class="card mb-4">
                    <header class="card-header">
                        <i class="fas fa-info-circle me-2" aria-hidden="true"></i>Order Summary
                    </header>
                    <div class="card-body">
                        <dl class="row mb-0">
                            <dt class="col-5 text-muted">Order ID</dt>
                            <dd class="col-7 fw-semibold">#{{ $order->order_number }}</dd>

                            <dt class="col-5 text-muted">Date</dt>
                            <dd class="col-7">{{ $order->created_at->locale('id')->isoFormat('D MMM YYYY HH:mm') }}</dd>

                            <dt class="col-5 text-muted">Status</dt>
                            <dd class="col-7">
                                <span class="badge bg-{{ $order->status_badge }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </dd>

                            <dt class="col-5 text-muted">Payment</dt>
                            <dd class="col-7">
                                <span class="badge bg-{{ $order->payment_status_badge }}">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                            </dd>

                            @if ($order->payment_method)
                                <dt class="col-5 text-muted">Method</dt>
                                <dd class="col-7">{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</dd>
                            @endif

                            <dt class="col-5 text-muted">Subtotal</dt>
                            <dd class="col-7">Rp. {{ number_format($order->subtotal, 0, ',', '.') }}</dd>

                            @if ($order->shipping_cost > 0)
                                <dt class="col-5 text-muted">Shipping</dt>
                                <dd class="col-7">Rp. {{ number_format($order->shipping_cost, 0, ',', '.') }}</dd>
                            @endif

                            <dt class="col-5 fw-bold">Total</dt>
                            <dd class="col-7 fw-bold text-primary fs-5">
                                Rp. {{ number_format($order->total, 0, ',', '.') }}
                            </dd>
                        </dl>
                    </div>
                </div>

                {{-- Update Order Status --}}
                <div class="card mb-4">
                    <header class="card-header">
                        <i class="fas fa-edit me-2" aria-hidden="true"></i>Update Order Status
                    </header>
                    <div class="card-body">
                        <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="status" class="form-label">Order Status</label>
                                <select name="status" id="status" class="form-select">
                                    @foreach (['pending', 'processing', 'shipped', 'completed', 'cancelled'] as $s)
                                        <option value="{{ $s }}"
                                            {{ $order->status === $s ? 'selected' : '' }}>
                                            {{ ucfirst($s) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-save me-1" aria-hidden="true"></i> Update Status
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Update Payment Status --}}
                <div class="card mb-4">
                    <header class="card-header">
                        <i class="fas fa-credit-card me-2" aria-hidden="true"></i>Update Payment
                    </header>
                    <div class="card-body">
                        <form action="{{ route('admin.orders.update-payment', $order) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="payment_status" class="form-label">Payment Status</label>
                                <select name="payment_status" id="payment_status" class="form-select">
                                    @foreach (['unpaid', 'paid', 'refunded'] as $ps)
                                        <option value="{{ $ps }}"
                                            {{ $order->payment_status === $ps ? 'selected' : '' }}>
                                            {{ ucfirst($ps) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fas fa-save me-1" aria-hidden="true"></i> Update Payment
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Danger Zone --}}
                <div class="card mb-4 border-danger">
                    <header class="card-header bg-danger text-white">
                        <i class="fas fa-exclamation-triangle me-2" aria-hidden="true"></i>Danger Zone
                    </header>
                    <div class="card-body">
                        <form action="{{ route('admin.orders.destroy', $order) }}" method="POST"
                            onsubmit="return confirm('Hapus order ini permanen? Stok akan dikembalikan.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100">
                                <i class="fas fa-trash me-1" aria-hidden="true"></i> Hapus Order
                            </button>
                        </form>
                    </div>
                </div>

            </aside>

        </div>
    </div>
@endsection
