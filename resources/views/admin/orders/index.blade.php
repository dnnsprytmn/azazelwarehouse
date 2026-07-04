@extends('layouts.admin')

@section('title', 'Orders Management')

@section('content')
    <div class="container-fluid px-4">

        {{-- Page header --}}
        <header class="d-flex justify-content-between align-items-center mt-4 mb-4 flex-wrap gap-2">
            <div>
                <h1 class="mb-1">Orders</h1>
                <nav aria-label="Breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Orders</li>
                    </ol>
                </nav>
            </div>
            <span class="badge bg-primary fs-6 px-3 py-2">
                {{ $counts['all'] }} Total Orders
            </span>
        </header>

        {{-- Search + Status filter --}}
        <div class="card mb-3">
            <div class="card-body">
                {{-- Search + Sort row (sama seperti products) --}}
                <form method="GET" action="{{ route('admin.orders.index') }}" role="search" id="orderFilterForm">
                    <input type="hidden" name="status" value="{{ $status }}">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-5">
                            <div class="input-group">
                                <span class="input-group-text" aria-hidden="true">
                                    <i class="fas fa-search"></i>
                                </span>
                                <label for="orderSearch" class="visually-hidden">Search orders</label>
                                <input id="orderSearch" type="search" class="form-control" name="search"
                                    value="{{ $search }}" placeholder="Search by order ID or customer...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label for="orderSort" class="visually-hidden">Sort by</label>
                            <select id="orderSort" class="form-select" name="sort" onchange="this.form.submit()">
                                <option value="latest" {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>Latest
                                </option>
                                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest</option>
                                <option value="highest" {{ request('sort') == 'highest' ? 'selected' : '' }}>Highest Total
                                </option>
                                <option value="lowest" {{ request('sort') == 'lowest' ? 'selected' : '' }}>Lowest Total
                                </option>
                            </select>
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-1" aria-hidden="true"></i> Search
                            </button>
                            @if ($search || $status !== 'all' || request('sort', 'latest') !== 'latest')
                                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary ms-1">
                                    <i class="fas fa-times me-1" aria-hidden="true"></i> Clear
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Status pills (di bawah search, sama seperti products) --}}
        <nav class="mb-3" aria-label="Order status filter">
            <div class="order-status-pills">
                @foreach ([
            'all' => ['label' => 'Semua', 'dot' => '#6c757d'],
            'pending' => ['label' => 'Pending', 'dot' => '#ffc107'],
            'processing' => ['label' => 'Processing', 'dot' => '#17a2b8'],
            'shipped' => ['label' => 'Shipped', 'dot' => '#0d6efd'],
            'completed' => ['label' => 'Completed', 'dot' => '#28a745'],
            'cancelled' => ['label' => 'Cancelled', 'dot' => '#dc3545'],
        ] as $key => $cfg)
                    <a href="{{ route('admin.orders.index', array_merge(request()->only('search', 'sort'), ['status' => $key])) }}"
                        class="status-pill"
                        style="border-color:{{ $cfg['dot'] }};color:{{ $status === $key ? '#fff' : $cfg['dot'] }};background:{{ $status === $key ? $cfg['dot'] : '#fff' }};"
                        aria-current="{{ $status === $key ? 'page' : 'false' }}">
                        <span class="status-dot"
                            style="background:{{ $status === $key ? 'rgba(255,255,255,0.7)' : $cfg['dot'] }};"></span>
                        {{ $cfg['label'] }}
                        <strong>{{ $counts[$key] }}</strong>
                    </a>
                @endforeach
            </div>
        </nav>

        {{-- Orders table --}}
        <div class="card mb-4">
            <header class="card-header d-flex justify-content-between align-items-center">
                <span>
                    <i class="fas fa-shopping-cart me-1" aria-hidden="true"></i> Orders List
                    @if ($search)
                        — <small class="text-muted">results for "<strong>{{ $search }}</strong>"</small>
                    @endif
                </span>
            </header>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th class="text-end">Total</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Payment</th>
                                <th class="text-center" width="120">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.orders.show', $order) }}"
                                            class="fw-semibold text-decoration-none">
                                            #{{ $order->order_number }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $order->customer_name ?? 'Guest' }}</div>
                                        <small class="text-muted">{{ $order->customer_email }}</small>
                                    </td>
                                    <td>
                                        <span title="{{ $order->created_at->format('d M Y H:i') }}">
                                            {{ $order->created_at->locale('id')->isoFormat('D MMM YY') }}
                                        </span>
                                    </td>
                                    <td class="text-end fw-semibold">
                                        Rp. {{ number_format($order->total, 0, ',', '.') }}
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-{{ $order->status_badge }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-{{ $order->payment_status_badge }}">
                                            {{ ucfirst($order->payment_status) }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <a href="{{ route('admin.orders.show', $order) }}"
                                                class="btn btn-sm btn-outline-info" title="View">
                                                <i class="fas fa-eye" aria-hidden="true"></i>
                                            </a>
                                            <a href="{{ route('admin.orders.print', $order) }}"
                                                class="btn btn-sm btn-outline-secondary" title="Print" target="_blank"
                                                rel="noopener">
                                                <i class="fas fa-print" aria-hidden="true"></i>
                                            </a>
                                            <form action="{{ route('admin.orders.destroy', $order) }}" method="POST"
                                                onsubmit="return confirm('Hapus order ini? Stok akan dikembalikan.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    title="Delete">
                                                    <i class="fas fa-trash" aria-hidden="true"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state">
                                            <div class="empty-state__icon">
                                                <i class="fas fa-shopping-cart" aria-hidden="true"></i>
                                            </div>
                                            <h5 class="empty-state__title">
                                                @if ($search)
                                                    Pesanan tidak ditemukan
                                                @else
                                                    Belum ada pesanan
                                                @endif
                                            </h5>
                                            <p class="empty-state__text">
                                                @if ($search)
                                                    Tidak ada hasil untuk "<strong>{{ $search }}</strong>"
                                                @elseif($status !== 'all')
                                                    Tidak ada pesanan dengan status <strong>{{ ucfirst($status) }}</strong>
                                                @else
                                                    Pesanan dari pelanggan akan muncul di sini
                                                @endif
                                            </p>
                                            @if ($search || $status !== 'all')
                                                <a href="{{ route('admin.orders.index') }}"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-times me-1" aria-hidden="true"></i> Clear filter
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($orders->hasPages())
                <footer class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <small class="text-muted">
                        Showing {{ $orders->firstItem() }}–{{ $orders->lastItem() }} of {{ $orders->total() }}
                    </small>
                    {{ $orders->appends(request()->query())->links('pagination::bootstrap-5') }}
                </footer>
            @endif
        </div>

    </div>
@endsection
