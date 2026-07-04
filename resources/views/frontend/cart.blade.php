@extends('layouts.app')

@section('title', 'Shopping Cart - AzazeL Warehouse')
@section('meta_description', 'Your shopping cart at AzazeL Warehouse.')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-content">

                    <div class="heading-section">
                        <h4><em>Keranjang</em> Kamu</h4>
                    </div>

                    <section class="cart-section products-section" aria-label="Shopping Cart">

                        @if (session('error'))
                            <div class="alert-custom alert-danger mb-3" role="alert">
                                <i class="fa fa-exclamation-circle me-2"></i>{{ session('error') }}
                            </div>
                        @endif
                        @if (session('success'))
                            <div class="alert-custom alert-success mb-3" role="alert">
                                <i class="fa fa-check-circle me-2"></i>{{ session('success') }}
                            </div>
                        @endif

                        @if (session()->get('cart') && count(session()->get('cart')) > 0)
                            @php $total = 0; @endphp

                            <div class="cart-layout">

                                {{-- Kiri: daftar item --}}
                                <div class="cart-items-col">

                                    {{-- Header kolom --}}
                                    <div class="cart-col-header">
                                        <span><i class="fa fa-shopping-bag me-2"></i>{{ count(session()->get('cart')) }}
                                            Item</span>
                                        <a href="{{ route('shop.all') }}" class="cart-continue-link">
                                            <i class="fa fa-plus me-1"></i> Tambah Produk
                                        </a>
                                    </div>

                                    <ul class="list-unstyled mb-0">
                                        @foreach (session()->get('cart') as $id => $details)
                                            @php
                                                $subtotal = $details['price'] * $details['quantity'];
                                                $total += $subtotal;
                                            @endphp
                                            <li class="cart-item" data-id="{{ $id }}"
                                                data-name="{{ $details['name'] }}">
                                                <div class="cart-item-inner">
                                                    {{-- Gambar --}}
                                                    <div class="cart-item-img-wrap">
                                                        <img src="{{ $details['image'] }}" alt="{{ $details['name'] }}"
                                                            onerror="this.src='https://via.placeholder.com/100x100/27292a/ec6090?text=?'">
                                                    </div>

                                                    {{-- Info --}}
                                                    <div class="cart-item-info">
                                                        <p class="cart-item-name">{{ $details['name'] }}</p>
                                                        <p class="cart-item-price">Rp.
                                                            {{ number_format($details['price'], 0, ',', '.') }}</p>
                                                        <div class="cart-item-qty">
                                                            <span class="qty-label">Qty:</span>
                                                            <span class="qty-value">{{ $details['quantity'] }}</span>
                                                        </div>
                                                    </div>

                                                    {{-- Kanan: subtotal + hapus --}}
                                                    <div class="cart-item-right">
                                                        <p class="cart-item-subtotal" id="subtotal-{{ $id }}">
                                                            Rp. {{ number_format($subtotal, 0, ',', '.') }}
                                                        </p>
                                                        <button class="cart-remove-btn"
                                                            onclick="showRemoveModal({{ $id }}, '{{ addslashes($details['name']) }}')"
                                                            aria-label="Hapus {{ $details['name'] }}">
                                                            <i class="fa fa-trash-alt"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>

                                {{-- Kanan: ringkasan --}}
                                <aside class="cart-summary-col">
                                    <div class="cart-summary-card">

                                        <h2 class="cart-summary-title">
                                            <i class="fa fa-receipt me-2"></i>Order Summary
                                        </h2>

                                        <div class="cart-summary-body">
                                            <div class="cart-summary-row">
                                                <span>Subtotal</span>
                                                <span id="subtotal-total">Rp.
                                                    {{ number_format($total, 0, ',', '.') }}</span>
                                            </div>
                                            <div class="cart-summary-row">
                                                <span>Ongkir</span>
                                                <span style="color:#aaa;font-size:12px;">Menyesuaikan lokasi</span>
                                            </div>
                                            <div class="cart-summary-row cart-summary-total">
                                                <span>Total</span>
                                                <span id="grand-total">Rp. {{ number_format($total, 0, ',', '.') }}</span>
                                            </div>
                                        </div>

                                        <a href="{{ route('checkout') }}" class="cart-btn-checkout">
                                            <i class="fa fa-lock me-2"></i> Checkout Sekarang
                                        </a>
                                        <a href="{{ route('shop.all') }}" class="cart-btn-continue">
                                            <i class="fa fa-arrow-left me-2"></i> Lanjut Belanja
                                        </a>

                                        {{-- Trust badges --}}
                                        <div class="cart-trust">
                                            <div class="cart-trust-item">
                                                <i class="fa fa-lock"></i>
                                                <span>Pembayaran Aman</span>
                                            </div>
                                            <div class="cart-trust-item">
                                                <i class="fa fa-truck"></i>
                                                <span>Pengiriman Kapan Saja</span>
                                            </div>
                                            <div class="cart-trust-item">
                                                <i class="fa fa-headset"></i>
                                                <span>24/7 Support</span>
                                            </div>
                                        </div>
                                    </div>
                                </aside>
                            </div>
                        @else
                            {{-- Empty Cart --}}
                            <div class="cart-empty">
                                <div class="cart-empty-inner">
                                    <div class="cart-empty-icon">
                                        <i class="fa fa-shopping-cart"></i>
                                    </div>
                                    <h2>Keranjang Masih Kosong</h2>
                                    <p>Yuk, isi keranjang dengan produk favoritmu!</p>
                                    <a href="{{ route('shop.all') }}" class="cart-btn-checkout"
                                        style="display:inline-flex;width:auto;padding:13px 32px;">
                                        <i class="fa fa-shopping-bag me-2"></i> Mulai Belanja
                                    </a>
                                </div>
                            </div>
                        @endif

                    </section>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Hapus --}}
    <div class="custom-modal" id="removeModal" role="dialog" aria-modal="true" aria-labelledby="removeModalTitle">
        <div class="modal-box">
            <button class="modal-close" onclick="closeRemoveModal()" aria-label="Close">
                <i class="fa fa-times"></i>
            </button>
            <span class="modal-icon">🗑️</span>
            <h2 id="removeModalTitle" class="modal-title">Hapus <em>Item?</em></h2>
            <p class="modal-subtitle">
                Yakin hapus <strong id="modalProductName">item ini</strong> dari keranjang?
            </p>
            <div class="modal-actions">
                <button class="btn-modal btn-cancel" onclick="closeRemoveModal()">
                    <i class="fa fa-times me-1"></i> Batal
                </button>
                <button class="btn-modal btn-danger" id="confirmRemoveBtn">
                    <i class="fa fa-trash me-1"></i> Hapus
                </button>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            let removeItemId = null;

            function showRemoveModal(id, name) {
                removeItemId = id;
                document.getElementById('modalProductName').textContent = name;
                document.getElementById('removeModal').classList.add('show');
                document.body.style.overflow = 'hidden';
                document.getElementById('confirmRemoveBtn').focus();
            }

            function closeRemoveModal() {
                document.getElementById('removeModal').classList.remove('show');
                document.body.style.overflow = '';
                removeItemId = null;
            }

            document.getElementById('confirmRemoveBtn').addEventListener('click', function() {
                if (removeItemId) window.location.href = `{{ url('remove-from-cart') }}/${removeItemId}`;
            });
            document.getElementById('removeModal').addEventListener('click', function(e) {
                if (e.target === this) closeRemoveModal();
            });
            document.addEventListener('keydown', e => {
                if (e.key === 'Escape') closeRemoveModal();
            });
        </script>
    @endpush
@endsection
