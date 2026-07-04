@extends('layouts.app')

@section('title', 'Home - AzazeL Warehouse')
@section('meta_description', 'AzazeL Warehouse — Thrift & Streetwear store. Browse hoodies, crewnecks, and more.')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-content">

                    {{-- ===== HERO BANNER ===== --}}
                    <section class="main-banner" aria-label="Hero banner">
                        <div class="row">
                            <div class="col-lg-7">
                                <div class="header-text">
                                    <p>Welcome To AzazeL Warehouse</p>
                                    <h4><em>Browse</em> Our Popular Products Here</h4>
                                    <div class="main-button">
                                        <a href="{{ route('shop.all') }}">Shop Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- ===== MOST POPULAR PRODUCTS ===== --}}
                    <div class="heading-section mt-5">
                        <h4 id="popular-heading"><em>Most Popular</em> Products</h4>
                    </div>

                    <section class="products-section" aria-labelledby="popular-heading">
                        <div class="row g-3">
                            @forelse($products as $product)
                                <div class="col-6 col-sm-6 col-lg-3">
                                    <div class="product-card">

                                        {{-- Image + Badge --}}
                                        <a href="{{ route('product.show', $product->id) }}" class="product-card__img-link">
                                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                                class="product-card__img" loading="lazy">
                                            {{-- Badge di dalam gambar --}}
                                            @if ($product->stock <= 0)
                                                <span class="product-badge badge-soldout">
                                                    <i class="fa fa-times-circle" aria-hidden="true"></i> Sold Out
                                                </span>
                                                <div class="product-overlay" aria-hidden="true"><span>Sold Out</span></div>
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

                                        {{-- Info --}}
                                        <div class="product-card__body">
                                            <h3 class="product-card__name">
                                                <a href="{{ route('product.show', $product->id) }}">{{ $product->name }}</a>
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
                                                    {{ $product->rating ?? 4.5 }}
                                                </span>
                                                @if ($product->stock > 0)
                                                    @if ($product->stock <= 5)
                                                        <span class="stock-badge low-stock">
                                                            <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                                                            {{ $product->stock }} left!
                                                        </span>
                                                    @else
                                                        <span class="stock-badge in-stock">
                                                            <i class="fa fa-check-circle" aria-hidden="true"></i> In Stock
                                                        </span>
                                                    @endif
                                                @else
                                                    <span class="stock-badge out-of-stock">
                                                        <i class="fa fa-times-circle" aria-hidden="true"></i> Sold Out
                                                    </span>
                                                @endif
                                            </div>

                                            {{-- Add to Cart --}}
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
                            @empty
                                <div class="col-12 text-center py-5">
                                    <i class="fa fa-box fa-4x text-muted mb-3 d-block" aria-hidden="true"></i>
                                    <h3 style="color:#fff;">No products found</h3>
                                    <p class="text-muted">Check back later for new products.</p>
                                </div>
                            @endforelse
                        </div>

                        @if ($products->count() > 0)
                            <div class="text-center mt-4">
                                <div class="main-button">
                                    <a href="{{ route('shop.all') }}">Discover More Products</a>
                                </div>
                            </div>
                        @endif
                    </section>

                    {{-- ===== SHOP CATEGORIES ===== --}}
                    <section class="gaming-library" aria-labelledby="categories-heading">
                        <header class="heading-section">
                            <h4 id="categories-heading"><em>Shop</em> Categories</h4>
                        </header>

                        <div class="item">
                            <ul>
                                <li><i class="fa fa-tag fa-2x text-primary" aria-hidden="true"></i></li>
                                <li>
                                    <h4>All Products</h4><span>Browse all products</span>
                                </li>
                                <li>
                                    <h4>Items</h4><span>{{ $products->count() }} Products</span>
                                </li>
                                <li>
                                    <h4>Popular</h4><span>Best Sellers</span>
                                </li>
                                <li>
                                    <h4>Available</h4><span>In Stock</span>
                                </li>
                                <li>
                                    <div class="main-border-button"><a href="{{ route('shop.all') }}">Shop Now</a></div>
                                </li>
                            </ul>
                        </div>

                        <div class="item">
                            <ul>
                                <li><i class="fa fa-star fa-2x text-warning" aria-hidden="true"></i></li>
                                <li>
                                    <h4>Popular Items</h4><span>Most loved products</span>
                                </li>
                                <li>
                                    <h4>Top Rated</h4><span>High Ratings</span>
                                </li>
                                <li>
                                    <h4>Best Sellers</h4><span>Most Sold</span>
                                </li>
                                <li>
                                    <h4>Featured</h4><span>Editor's Pick</span>
                                </li>
                                <li>
                                    <div class="main-border-button"><a href="{{ route('shop.popular') }}">View Popular</a>
                                    </div>
                                </li>
                            </ul>
                        </div>

                        <div class="item last-item">
                            <ul>
                                <li><i class="fa fa-tag fa-2x text-danger" aria-hidden="true"></i></li>
                                <li>
                                    <h4>Sale Items</h4><span>Special discounts</span>
                                </li>
                                <li>
                                    <h4>On Sale</h4><span>Limited Time</span>
                                </li>
                                <li>
                                    <h4>Discount</h4><span>Up to 50%</span>
                                </li>
                                <li>
                                    <h4>Hurry Up!</h4><span>Limited Stock</span>
                                </li>
                                <li>
                                    <div class="main-border-button"><a href="{{ route('shop.sale') }}">View Sales</a></div>
                                </li>
                            </ul>
                        </div>

                        <div class="main-button">
                            <a href="{{ route('shop.all') }}">View All Products</a>
                        </div>
                    </section>

                </div>
            </div>
        </div>
    </div>
@endsection
