@extends('layouts.app')

@section('title', $product->name . ' - AzazeL Warehouse')
@section('meta_description', $product->description ?? 'Buy ' . $product->name . ' at AzazeL Warehouse.')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-content">

                    {{-- Breadcrumb --}}
                    <nav aria-label="Breadcrumb" class="pd-breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('shop.all') }}">Shop</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
                        </ol>
                    </nav>

                    <section class="pd-section">
                        <div class="row g-0">

                            {{-- Kolom Gambar --}}
                            <div class="col-lg-5">
                                <div class="pd-image-box">
                                    {{-- Badge --}}
                                    @if ($product->stock <= 0)
                                        <span class="product-badge badge-soldout">
                                            <i class="fa fa-times-circle"></i> Sold Out
                                        </span>
                                        <div class="product-overlay"><span>Sold Out</span></div>
                                    @elseif($product->is_sale && $product->sale_price)
                                        <span class="product-badge badge-sale">
                                            <i class="fa fa-tag"></i> Sale
                                        </span>
                                    @elseif($product->is_popular)
                                        <span class="product-badge badge-popular">
                                            <i class="fa fa-star"></i> Popular
                                        </span>
                                    @endif

                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="pd-image">
                                </div>
                            </div>

                            {{-- Kolom Info --}}
                            <div class="col-lg-7">
                                <div class="pd-info">

                                    {{-- Nama --}}
                                    <h1 class="pd-name">{{ $product->name }}</h1>

                                    {{-- Rating --}}
                                    <div class="pd-rating">
                                        @php $rating = (int)($product->rating ?? 5); @endphp
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="fa fa-star {{ $i <= $rating ? 'filled' : 'empty' }}"></i>
                                        @endfor
                                        <span class="pd-rating-text">({{ $rating }}/5)</span>
                                    </div>

                                    {{-- Harga --}}
                                    <div class="pd-price">
                                        @if ($product->sale_price)
                                            <s class="pd-price-original">Rp.
                                                {{ number_format($product->price, 0, ',', '.') }}</s>
                                            <span class="pd-price-sale">Rp.
                                                {{ number_format($product->sale_price, 0, ',', '.') }}</span>
                                            @php $discount = round((($product->price - $product->sale_price) / $product->price) * 100); @endphp
                                            <span class="pd-discount">-{{ $discount }}%</span>
                                        @else
                                            <span class="pd-price-normal">Rp.
                                                {{ number_format($product->price, 0, ',', '.') }}</span>
                                        @endif
                                    </div>

                                    {{-- Divider --}}
                                    <div class="pd-divider"></div>

                                    {{-- Detail grid --}}
                                    <div class="pd-meta-grid">
                                        <div class="pd-meta-item">
                                            <span class="pd-meta-label"><i class="fa fa-box"></i> Stok</span>
                                            @if ($product->stock > 5)
                                                <span class="stock-badge in-stock">
                                                    <i class="fa fa-check-circle"></i> {{ $product->stock }} tersedia
                                                </span>
                                            @elseif($product->stock > 0)
                                                <span class="stock-badge low-stock">
                                                    <i class="fa fa-exclamation-triangle"></i> {{ $product->stock }}
                                                    tersisa!
                                                </span>
                                            @else
                                                <span class="stock-badge out-of-stock">
                                                    <i class="fa fa-times-circle"></i> Habis
                                                </span>
                                            @endif
                                        </div>
                                        <div class="pd-meta-item">
                                            <span class="pd-meta-label"><i class="fa fa-tag"></i> Kategori</span>
                                            <span class="pd-meta-value">
                                                {{ $product->is_sale ? 'Sale' : ($product->is_popular ? 'Popular' : 'Regular') }}
                                            </span>
                                        </div>
                                        <div class="pd-meta-item">
                                            <span class="pd-meta-label"><i class="fa fa-truck"></i> Ongkir</span>
                                            <span class="pd-meta-value" style="font-size:11px;">Menyesuaikan lokasi</span>
                                        </div>
                                        {{-- <div class="pd-meta-item">
                                            <span class="pd-meta-label"><i class="fa fa-shield-alt"></i> Garansi</span>
                                            <span class="pd-meta-value">7 Hari Retur</span>
                                        </div> --}}
                                    </div>

                                    {{-- Divider --}}
                                    <div class="pd-divider"></div>

                                    {{-- Deskripsi --}}
                                    @if ($product->description)
                                        <div class="pd-desc">
                                            <h3 class="pd-desc-title"><i class="fa fa-info-circle"></i> Deskripsi</h3>
                                            <p class="pd-desc-text">{{ $product->description }}</p>
                                        </div>
                                    @endif

                                    {{-- Aksi --}}
                                    <div class="pd-actions">
                                        @if ($product->stock > 0)
                                            <a href="{{ route('product.add-to-cart', $product->id) }}" class="pd-btn-cart">
                                                <i class="fa fa-cart-plus"></i> Add to Cart
                                            </a>
                                        @else
                                            <button class="pd-btn-cart pd-btn-disabled" disabled>
                                                <i class="fa fa-times-circle"></i> Sold Out
                                            </button>
                                        @endif
                                        <a href="{{ route('shop.all') }}" class="pd-btn-back">
                                            <i class="fa fa-arrow-left"></i> Kembali
                                        </a>
                                    </div>

                                    {{-- Trust badges --}}
                                    <div class="pd-trust">
                                        <div class="pd-trust-item">
                                            <i class="fa fa-lock"></i>
                                            <span>Pembayaran Aman</span>
                                        </div>
                                        <div class="pd-trust-item">
                                            <i class="fa fa-truck"></i>
                                            <span>Pengiriman Kapan Saja</span>
                                        </div>
                                        <div class="pd-trust-item">
                                            <i class="fa fa-headset"></i>
                                            <span>24/7 Support</span>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </section>

                </div>
            </div>
        </div>
    </div>
@endsection
