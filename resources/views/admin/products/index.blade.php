@extends('layouts.admin')

@section('title', 'Products Management')

@section('content')
    <div class="container-fluid px-4">

        {{-- Page header --}}
        <header class="d-flex justify-content-between align-items-center mt-4 mb-4 flex-wrap gap-2">
            <div>
                <h1 class="mb-1">Products</h1>
                <nav aria-label="Breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Products</li>
                    </ol>
                </nav>
            </div>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1" aria-hidden="true"></i> Add New Product
            </a>
        </header>

        {{-- Search + Filter bar --}}
        <div class="card mb-3">
            <div class="card-body py-3">
                <form method="GET" action="{{ route('admin.products.index') }}" role="search">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-5">
                            <div class="input-group">
                                <span class="input-group-text" aria-hidden="true">
                                    <i class="fas fa-search"></i>
                                </span>
                                <label for="searchInput" class="visually-hidden">Search products</label>
                                <input type="search" id="searchInput" class="form-control" name="search"
                                    value="{{ $search }}" placeholder="Search by name or description...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label for="sortSelect" class="visually-hidden">Sort by</label>
                            <select id="sortSelect" class="form-select" name="sort" onchange="this.form.submit()">
                                <option value="latest" {{ $sort == 'latest' ? 'selected' : '' }}>Latest</option>
                                <option value="oldest" {{ $sort == 'oldest' ? 'selected' : '' }}>Oldest</option>
                                <option value="price_high" {{ $sort == 'price_high' ? 'selected' : '' }}>Price: High→Low
                                </option>
                                <option value="price_low" {{ $sort == 'price_low' ? 'selected' : '' }}>Price: Low→High
                                </option>
                                <option value="name_asc" {{ $sort == 'name_asc' ? 'selected' : '' }}>Name A→Z</option>
                                <option value="name_desc" {{ $sort == 'name_desc' ? 'selected' : '' }}>Name Z→A</option>
                            </select>
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-1" aria-hidden="true"></i> Search
                            </button>
                            @if ($search || $status !== 'all' || $sort !== 'latest')
                                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary ms-1">
                                    <i class="fas fa-times me-1" aria-hidden="true"></i> Clear
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Status pills --}}
        <nav class="mb-3" aria-label="Product status filter">
            <div class="order-status-pills">
                @foreach ([
            'all' => ['label' => 'Semua', 'dot' => '#6c757d'],
            'active' => ['label' => 'Active', 'dot' => '#28a745'],
            'inactive' => ['label' => 'Inactive', 'dot' => '#6c757d'],
            'low_stock' => ['label' => 'Low Stock', 'dot' => '#ffc107'],
            'out_of_stock' => ['label' => 'Out of Stock', 'dot' => '#dc3545'],
        ] as $key => $cfg)
                    <a href="{{ route('admin.products.index', array_merge(request()->only('search', 'sort'), ['status' => $key])) }}"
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

        {{-- Products table --}}
        <div class="card mb-4">
            <header class="card-header d-flex justify-content-between align-items-center">
                <span>
                    <i class="fas fa-box me-1" aria-hidden="true"></i> Products List
                    <span class="badge bg-primary ms-1">{{ $products->total() }}</span>
                </span>
                @if ($search)
                    <small class="text-muted">Results for: "<strong>{{ $search }}</strong>"</small>
                @endif
            </header>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="50" class="text-center">#</th>
                                <th width="70">Image</th>
                                <th>Name</th>
                                <th class="text-end">Price</th>
                                <th class="text-end">Sale Price</th>
                                <th class="text-center">Stock</th>
                                <th class="text-center">Rating</th>
                                <th class="text-center" width="120">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $index => $product)
                                <tr>
                                    <td class="text-center text-muted">{{ $products->firstItem() + $index }}</td>
                                    <td>
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                            class="product-image" width="50" height="50"
                                            style="object-fit:cover;border-radius:6px;">
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $product->name }}</div>
                                        <div class="mt-1">
                                            @if (!$product->is_active)
                                                <span class="badge bg-secondary">Inactive</span>
                                            @endif
                                            @if ($product->is_popular)
                                                <span class="badge bg-warning text-dark">Popular</span>
                                            @endif
                                            @if ($product->is_sale)
                                                <span class="badge bg-danger">Sale</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-end fw-semibold">
                                        Rp. {{ number_format($product->price, 0, ',', '.') }}
                                    </td>
                                    <td class="text-end">
                                        @if ($product->sale_price)
                                            <span class="text-danger fw-semibold">
                                                Rp. {{ number_format($product->sale_price, 0, ',', '.') }}
                                            </span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($product->stock <= 0)
                                            <span class="stock-badge out-of-stock">
                                                <i class="fas fa-times-circle me-1"
                                                    aria-hidden="true"></i>{{ $product->stock }}
                                            </span>
                                        @elseif($product->stock <= 5)
                                            <span class="stock-badge low-stock">
                                                <i class="fas fa-exclamation-triangle me-1"
                                                    aria-hidden="true"></i>{{ $product->stock }}
                                            </span>
                                        @else
                                            <span class="stock-badge in-stock">
                                                <i class="fas fa-check-circle me-1"
                                                    aria-hidden="true"></i>{{ $product->stock }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="fa{{ $i <= $product->rating ? 's' : 'r' }} fa-star text-warning"
                                                aria-hidden="true"></i>
                                        @endfor
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <a href="{{ route('admin.products.edit', $product) }}"
                                                class="btn btn-sm btn-outline-primary" title="Edit">
                                                <i class="fas fa-edit" aria-hidden="true"></i>
                                            </a>
                                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                                onsubmit="return confirm('Hapus produk ini dan gambarnya?')">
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
                                    <td colspan="8">
                                        <div class="empty-state">
                                            <div class="empty-state__icon">
                                                <i class="fas fa-box-open" aria-hidden="true"></i>
                                            </div>
                                            <h5 class="empty-state__title">
                                                @if ($search)
                                                    Produk tidak ditemukan
                                                @else
                                                    Belum ada produk
                                                @endif
                                            </h5>
                                            <p class="empty-state__text">
                                                @if ($search)
                                                    Tidak ada hasil untuk "<strong>{{ $search }}</strong>"
                                                @elseif($status !== 'all')
                                                    Tidak ada produk dengan status
                                                    <strong>{{ ucfirst(str_replace('_', ' ', $status)) }}</strong>
                                                @else
                                                    Mulai tambahkan produk pertama kamu
                                                @endif
                                            </p>
                                            <div class="d-flex gap-2 justify-content-center flex-wrap">
                                                @if ($search || $status !== 'all')
                                                    <a href="{{ route('admin.products.index') }}"
                                                        class="btn btn-sm btn-outline-secondary">
                                                        <i class="fas fa-times me-1" aria-hidden="true"></i> Clear filter
                                                    </a>
                                                @endif
                                                <a href="{{ route('admin.products.create') }}"
                                                    class="btn btn-sm btn-primary">
                                                    <i class="fas fa-plus me-1" aria-hidden="true"></i> Tambah Produk
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($products->hasPages())
                <footer class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <small class="text-muted">
                        Showing {{ $products->firstItem() }}–{{ $products->lastItem() }} of {{ $products->total() }}
                    </small>
                    {{ $products->appends(request()->query())->links('pagination::bootstrap-5') }}
                </footer>
            @endif
        </div>

    </div>
@endsection
