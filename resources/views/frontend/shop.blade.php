@extends('layouts.app')

@section('title', ($title ?? 'Shop') . ' - AzazeL Warehouse')
@section('meta_description', 'Shop ' . ($title ?? 'all products') . ' at AzazeL Warehouse.')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-content">

                    <div class="heading-section">
                        <h4><em>{{ $title ?? 'All' }}</em> Products</h4>
                    </div>

                    <section class="products-section" aria-label="Product listing">

                        {{-- Filter Bar --}}
                        <nav class="filter-shop" aria-label="Product filters">
                            <div class="filter-left">
                                <span class="filter-label">
                                    <i class="fa fa-filter" aria-hidden="true"></i> Filter:
                                </span>
                                <div class="btn-group-filter" role="group">
                                    <a href="{{ route('shop.all') }}"
                                        class="btn-filter {{ request()->routeIs('shop.all') ? 'active' : '' }}">
                                        <i class="fa fa-th-large" aria-hidden="true"></i> All
                                    </a>
                                    <a href="{{ route('shop.popular') }}"
                                        class="btn-filter btn-popular {{ request()->routeIs('shop.popular') ? 'active' : '' }}">
                                        <i class="fa fa-star" aria-hidden="true"></i> Popular
                                    </a>
                                    <a href="{{ route('shop.new') }}"
                                        class="btn-filter btn-new {{ request()->routeIs('shop.new') ? 'active' : '' }}">
                                        <i class="fa fa-clock" aria-hidden="true"></i> New
                                    </a>
                                    <a href="{{ route('shop.sale') }}"
                                        class="btn-filter {{ request()->routeIs('shop.sale') ? 'active' : '' }}">
                                        <i class="fa fa-tag" aria-hidden="true"></i> Sale
                                    </a>
                                    <a href="{{ route('shop.soldout') }}"
                                        class="btn-filter btn-soldout {{ request()->routeIs('shop.soldout') ? 'active' : '' }}">
                                        <i class="fa fa-times-circle" aria-hidden="true"></i> Sold Out
                                    </a>
                                </div>
                            </div>
                            <div class="filter-right">
                                <p class="product-count mb-0">
                                    <i class="fa fa-box" aria-hidden="true"></i>
                                    <strong>{{ $products->count() }}</strong> produk
                                </p>
                            </div>
                        </nav>

                        {{-- Products Grid --}}
                        @if ($products->count() > 0)
                            <div class="row g-3">
                                @foreach ($products as $product)
                                    <div class="col-6 col-sm-6 col-lg-3">
                                        <div class="product-card">

                                            <a href="{{ route('product.show', $product->id) }}"
                                                class="product-card__img-link">
                                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                                    class="product-card__img" loading="lazy">
                                                @if ($product->stock <= 0)
                                                    <span class="product-badge badge-soldout">
                                                        <i class="fa fa-times-circle" aria-hidden="true"></i> Sold Out
                                                    </span>
                                                    <div class="product-overlay" aria-hidden="true"><span>Sold Out</span>
                                                    </div>
                                                @elseif($product->is_sale)
                                                    <span class="product-badge badge-sale">
                                                        <i class="fa fa-tag" aria-hidden="true"></i> Sale
                                                    </span>
                                                @elseif($product->is_popular)
                                                    <span class="product-badge badge-popular">
                                                        <i class="fa fa-star" aria-hidden="true"></i> Popular
                                                    </span>
                                                @elseif($product->created_at >= now()->subDays(7))
                                                    <span class="product-badge badge-new">
                                                        <i class="fa fa-clock" aria-hidden="true"></i> New
                                                    </span>
                                                @endif
                                            </a>

                                            <div class="product-card__body">
                                                <h3 class="product-card__name">
                                                    <a
                                                        href="{{ route('product.show', $product->id) }}">{{ $product->name }}</a>
                                                </h3>

                                                <div class="product-card__price">
                                                    @if ($product->sale_price)
                                                        <s class="price-original">Rp.
                                                            {{ number_format($product->price, 0, ',', '.') }}</s>
                                                        <span class="price-sale">Rp.
                                                            {{ number_format($product->sale_price, 0, ',', '.') }}</span>
                                                    @else
                                                        <span class="price-normal">Rp.
                                                            {{ number_format($product->price, 0, ',', '.') }}</span>
                                                    @endif
                                                </div>

                                                <div class="product-card__meta">
                                                    <span class="product-card__rating">
                                                        <i class="fa fa-star" aria-hidden="true"></i>
                                                        {{ $product->rating ?? 5 }}
                                                    </span>
                                                    @if ($product->stock > 0)
                                                        @if ($product->stock <= 5)
                                                            <span class="stock-badge low-stock">
                                                                <i class="fa fa-exclamation-triangle"
                                                                    aria-hidden="true"></i>
                                                                {{ $product->stock }} left!
                                                            </span>
                                                        @else
                                                            <span class="stock-badge in-stock">
                                                                <i class="fa fa-check-circle" aria-hidden="true"></i> In
                                                                Stock
                                                            </span>
                                                        @endif
                                                    @else
                                                        <span class="stock-badge out-of-stock">
                                                            <i class="fa fa-times-circle" aria-hidden="true"></i> Sold Out
                                                        </span>
                                                    @endif
                                                </div>

                                                @if ($product->stock > 0)
                                                    <a href="{{ route('product.add-to-cart', $product->id) }}"
                                                        class="product-card__btn"
                                                        aria-label="Add {{ $product->name }} to cart">
                                                        <i class="fa fa-cart-plus" aria-hidden="true"></i> Add to Cart
                                                    </a>
                                                @else
                                                    <button class="product-card__btn product-card__btn--disabled" disabled
                                                        aria-disabled="true">
                                                        <i class="fa fa-times-circle" aria-hidden="true"></i> Sold Out
                                                    </button>
                                                @endif
                                            </div>

                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="no-products" role="status">
                                <div class="no-products-icon">
                                    <i class="fa fa-box-open fa-4x" aria-hidden="true"></i>
                                </div>
                                <h3 class="no-products-title">No Products Found</h3>
                                <p class="no-products-text">Tidak ada produk yang sesuai.</p>
                                <div class="no-products-actions">
                                    <a href="{{ route('shop.all') }}" class="product-card__btn"
                                        style="display:inline-flex;width:auto;padding:10px 24px;">
                                        <i class="fa fa-arrow-left me-2" aria-hidden="true"></i>View All Products
                                    </a>
                                </div>
                            </div>
                        @endif

                    </section>

                </div>
            </div>
        </div>
    </div>
@endsection
