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
            <div class="card-body py-3">
                <div class="row g-2 align-items-center">
                    {{-- Status pills --}}
                    <div class="col-lg-8">
                        <nav aria-label="Order status filter">
                            <div class="d-flex flex-wrap gap-1">
                                @foreach ([
            'all' => ['label' => 'All', 'color' => 'secondary'],
            'pending' => ['label' => 'Pending', 'color' => 'warning'],
            'processing' => ['label' => 'Processing', 'color' => 'info'],
            'shipped' => ['label' => 'Shipped', 'color' => 'primary'],
            'completed' => ['label' => 'Completed', 'color' => 'success'],
            'cancelled' => ['label' => 'Cancelled', 'color' => 'danger'],
        ] as $key => $cfg)
                                    <a href="{{ route('admin.orders.index', array_merge(request()->only('search'), ['status' => $key])) }}"
                                        class="btn btn-sm {{ $status === $key ? 'btn-' . $cfg['color'] : 'btn-outline-' . $cfg['color'] }}"
                                        aria-current="{{ $status === $key ? 'page' : 'false' }}">
                                        {{ $cfg['label'] }}
                                        <span class="badge bg-white text-dark ms-1">{{ $counts[$key] }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </nav>
                    </div>
                    {{-- Search --}}
                    <div class="col-lg-4">
                        <form method="GET" action="{{ route('admin.orders.index') }}" role="search">
                            <input type="hidden" name="status" value="{{ $status }}">
                            <div class="input-group">
                                <label for="orderSearch" class="visually-hidden">Search orders</label>
                                <input id="orderSearch" type="search" class="form-control" name="search"
                                    value="{{ $search }}" placeholder="Search order, customer...">
                                <button class="btn btn-primary" type="submit" aria-label="Search">
                                    <i class="fas fa-search" aria-hidden="true"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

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
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                    <i class="fas fa-trash" aria-hidden="true"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3 d-block" aria-hidden="true"></i>
                                        <h5>No orders found</h5>
                                        <p class="text-muted">
                                            @if ($search)
                                                No results for "{{ $search }}"
                                            @else
                                                No orders yet
                                            @endif
                                        </p>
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
