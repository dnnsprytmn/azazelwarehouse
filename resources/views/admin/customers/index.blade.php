@extends('layouts.admin')

@section('title', 'Customers Management')

@section('content')
    <div class="container-fluid px-4">

        {{-- Page header --}}
        <header class="d-flex justify-content-between align-items-center mt-4 mb-4 flex-wrap gap-2">
            <div>
                <h1 class="mb-1">Customers</h1>
                <nav aria-label="Breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Customers</li>
                    </ol>
                </nav>
            </div>
            <span class="badge bg-primary fs-6 px-3 py-2">
                {{ $totalCustomers }} Unique Customers
            </span>
        </header>

        {{-- Stats cards --}}
        <div class="row g-3 mb-4">
            <div class="col-xl-4 col-md-6">
                <div class="card bg-danger text-white h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small opacity-75">Total Orders</div>
                            <div class="h3 mb-0 fw-bold">{{ number_format($totalOrders) }}</div>
                        </div>
                        <i class="fas fa-shopping-cart fa-2x opacity-50" aria-hidden="true"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6">
                <div class="card bg-success text-white h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small opacity-75">Total Revenue</div>
                            <div class="h3 mb-0 fw-bold">Rp. {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                        </div>
                        <i class="fas fa-money-bill-wave fa-2x opacity-50" aria-hidden="true"></i>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6">
                <div class="card bg-primary text-white h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small opacity-75">Average Spent</div>
                            <div class="h3 mb-0 fw-bold">Rp. {{ number_format($averageSpent, 0, ',', '.') }}</div>
                        </div>
                        <i class="fas fa-chart-line fa-2x opacity-50" aria-hidden="true"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Search + Sort --}}
        <div class="card mb-3">
            <div class="card-body py-3">
                <form method="GET" action="{{ route('admin.customers.index') }}" id="filterForm" role="search">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text" aria-hidden="true">
                                    <i class="fas fa-search"></i>
                                </span>
                                <label for="customerSearch" class="visually-hidden">Search customers</label>
                                <input id="customerSearch" type="search" class="form-control" name="search"
                                    value="{{ request('search') }}" placeholder="Search by name, email, or phone...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label for="sortSelect" class="visually-hidden">Sort by</label>
                            <select id="sortSelect" class="form-select" name="sort" onchange="this.form.submit()">
                                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest Order
                                </option>
                                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest Order
                                </option>
                                <option value="most_orders" {{ request('sort') == 'most_orders' ? 'selected' : '' }}>Most
                                    Orders</option>
                                <option value="most_spent" {{ request('sort') == 'most_spent' ? 'selected' : '' }}>Most
                                    Spent</option>
                                <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Name A–Z
                                </option>
                                <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Name Z–A
                                </option>
                            </select>
                        </div>
                        <div class="col-auto d-flex gap-1">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-1" aria-hidden="true"></i> Search
                            </button>
                            @if (request('search') || request('sort'))
                                <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times" aria-hidden="true"></i> Clear
                                </a>
                            @endif
                        </div>
                    </div>
                    @if (request('search'))
                        <p class="mt-2 mb-0 text-muted small">
                            Results for "<strong>{{ request('search') }}</strong>"
                            <span class="badge bg-primary ms-1">{{ $customers->total() }}</span>
                        </p>
                    @endif
                </form>
            </div>
        </div>

        {{-- Customers table --}}
        <div class="card mb-4">
            <header class="card-header">
                <i class="fas fa-users me-1" aria-hidden="true"></i> Customers List
                <span class="badge bg-primary ms-1">{{ $totalCustomers }}</span>
                <small class="text-muted ms-2">Unique by email</small>
            </header>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="50" class="text-center">#</th>
                                <th>Customer</th>
                                <th class="text-center">Orders</th>
                                <th class="text-end">Total Spent</th>
                                <th>Last Order</th>
                                <th class="text-center" width="80">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customers as $customer)
                                <tr>
                                    <td class="text-center text-muted">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $customer->customer_name ?? 'Guest' }}</div>
                                        <div class="text-muted small">{{ $customer->customer_email }}</div>
                                        @if ($customer->customer_phone)
                                            <div class="text-muted small">
                                                <i class="fas fa-phone me-1" aria-hidden="true"></i>
                                                {{ $customer->customer_phone }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-secondary">{{ $customer->total_orders }}</span>
                                    </td>
                                    <td class="text-end fw-semibold">
                                        Rp. {{ number_format($customer->total_spent, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        @if ($customer->last_order)
                                            <time datetime="{{ $customer->last_order }}">
                                                {{ \Carbon\Carbon::parse($customer->last_order)->locale('id')->isoFormat('D MMM YYYY') }}
                                            </time>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.customers.show', $customer->customer_email) }}"
                                            class="btn btn-sm btn-outline-info" title="View Details">
                                            <i class="fas fa-eye" aria-hidden="true"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="fas fa-users fa-3x text-muted mb-3 d-block" aria-hidden="true"></i>
                                        <h5>No customers found</h5>
                                        <p class="text-muted">Customers will appear here after their first order</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($customers->hasPages())
                <footer class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <small class="text-muted">
                        Showing {{ $customers->firstItem() }}–{{ $customers->lastItem() }} of {{ $customers->total() }}
                    </small>
                    {{ $customers->appends(request()->query())->links('pagination::bootstrap-5') }}
                </footer>
            @endif
        </div>

    </div>
@endsection
