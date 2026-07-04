@extends('layouts.app')

@section('title', 'Checkout - AzazeL Warehouse')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-content">

                    <div class="heading-section">
                        <h4><em>Checkout</em> Belanjaan Mu</h4>
                    </div>

                    <section class="checkout-section products-section" aria-label="Checkout">

                        @if ($errors->any())
                            <div class="alert-custom alert-danger" role="alert">
                                <i class="fa fa-exclamation-circle me-2" aria-hidden="true"></i>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row g-4">

                            {{-- Form Kiri --}}
                            <div class="col-lg-7">
                                <form action="{{ route('checkout.process') }}" method="POST" id="checkoutForm" novalidate>
                                    @csrf

                                    {{-- Customer Info --}}
                                    <fieldset class="checkout-fieldset">
                                        <legend class="checkout-legend">
                                            <i class="fa fa-user me-2" aria-hidden="true"></i>Customer Information
                                        </legend>
                                        <div class="checkout-fieldset-body">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="customer_name">Full Name <span
                                                                class="required">*</span></label>
                                                        <input type="text"
                                                            class="form-control @error('customer_name') is-invalid @enderror"
                                                            id="customer_name" name="customer_name"
                                                            value="{{ old('customer_name') }}"
                                                            placeholder="Enter your full name" autocomplete="name" required>
                                                        @error('customer_name')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="customer_email">Email <span
                                                                class="required">*</span></label>
                                                        <input type="email"
                                                            class="form-control @error('customer_email') is-invalid @enderror"
                                                            id="customer_email" name="customer_email"
                                                            value="{{ old('customer_email') }}"
                                                            placeholder="Enter your email" autocomplete="email" required>
                                                        @error('customer_email')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label for="customer_phone">Phone <span
                                                                class="required">*</span></label>
                                                        <input type="tel"
                                                            class="form-control @error('customer_phone') is-invalid @enderror"
                                                            id="customer_phone" name="customer_phone"
                                                            value="{{ old('customer_phone') }}"
                                                            placeholder="Enter your phone number" autocomplete="tel"
                                                            required>
                                                        @error('customer_phone')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>{{-- end checkout-fieldset-body --}}
                                    </fieldset>

                                    {{-- Shipping --}}
                                    <fieldset class="checkout-fieldset">
                                        <legend class="checkout-legend">
                                            <i class="fa fa-truck me-2" aria-hidden="true"></i>Shipping Address
                                        </legend>
                                        <div class="checkout-fieldset-body">
                                            <div class="row g-3">
                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label for="shipping_address">Address <span
                                                                class="required">*</span></label>
                                                        <textarea class="form-control @error('shipping_address') is-invalid @enderror" id="shipping_address"
                                                            name="shipping_address" rows="2" placeholder="Enter your address" autocomplete="street-address" required>{{ old('shipping_address') }}</textarea>
                                                        @error('shipping_address')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="shipping_city">City <span
                                                                class="required">*</span></label>
                                                        <input type="text"
                                                            class="form-control @error('shipping_city') is-invalid @enderror"
                                                            id="shipping_city" name="shipping_city"
                                                            value="{{ old('shipping_city') }}" placeholder="City" required>
                                                        @error('shipping_city')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="shipping_postal_code">Postal Code <span
                                                                class="required">*</span></label>
                                                        <input type="text"
                                                            class="form-control @error('shipping_postal_code') is-invalid @enderror"
                                                            id="shipping_postal_code" name="shipping_postal_code"
                                                            value="{{ old('shipping_postal_code') }}"
                                                            placeholder="Postal code" required>
                                                        @error('shipping_postal_code')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>{{-- end checkout-fieldset-body --}}
                                    </fieldset>

                                    {{-- Payment --}}
                                    <fieldset class="checkout-fieldset">
                                        <legend class="checkout-legend">
                                            <i class="fa fa-credit-card me-2" aria-hidden="true"></i>Payment Method
                                        </legend>
                                        <div class="checkout-fieldset-body">
                                            <div class="payment-methods" role="radiogroup"
                                                aria-label="Choose payment method">
                                                <div class="payment-method active">
                                                    <input type="radio" name="payment_method" id="bank_transfer"
                                                        value="bank_transfer" checked>
                                                    <label class="payment-label" for="bank_transfer">
                                                        <i class="fa fa-university" aria-hidden="true"></i>
                                                        <span>Bank Transfer</span>
                                                    </label>
                                                </div>
                                                <div class="payment-method">
                                                    <input type="radio" name="payment_method" id="credit_card"
                                                        value="credit_card">
                                                    <label class="payment-label" for="credit_card">
                                                        <i class="fa fa-credit-card" aria-hidden="true"></i>
                                                        <span>Credit Card</span>
                                                    </label>
                                                </div>
                                                <div class="payment-method">
                                                    <input type="radio" name="payment_method" id="e_wallet"
                                                        value="e_wallet">
                                                    <label class="payment-label" for="e_wallet">
                                                        <i class="fa fa-wallet" aria-hidden="true"></i>
                                                        <span>E-Wallet</span>
                                                    </label>
                                                </div>
                                            </div>
                                            @error('payment_method')
                                                <p class="text-danger mt-2" role="alert">{{ $message }}</p>
                                            @enderror
                                        </div>{{-- end checkout-fieldset-body --}}
                                    </fieldset>

                                    {{-- Notes --}}
                                    <fieldset class="checkout-fieldset">
                                        <legend class="checkout-legend">
                                            <i class="fa fa-sticky-note me-2" aria-hidden="true"></i>
                                            Order Notes <span style="font-weight:400;color:#666;">(Optional)</span>
                                        </legend>
                                        <div class="checkout-fieldset-body">
                                            <div class="form-group mb-0">
                                                <label for="notes" class="visually-hidden">Order notes</label>
                                                <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Any special notes?">{{ old('notes') }}</textarea>
                                            </div>
                                        </div>{{-- end checkout-fieldset-body --}}
                                    </fieldset>

                                </form>
                            </div>

                            {{-- Order Summary Kanan --}}
                            <div class="col-lg-5">
                                <div class="order-summary">
                                    <h4 class="order-summary__title"><em>Order</em> Summary</h4>

                                    @php
                                        $cart = session()->get('cart', []);
                                        $subtotal = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);
                                        $total = $subtotal;
                                    @endphp

                                    <ul class="list-unstyled mb-0">
                                        @foreach ($cart as $item)
                                            <li class="order-item">
                                                <span class="item-name">{{ $item['name'] }} &times;
                                                    {{ $item['quantity'] }}</span>
                                                <span class="item-price">Rp.
                                                    {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                                            </li>
                                        @endforeach
                                    </ul>

                                    <div class="order-summary__divider"></div>

                                    <div class="order-summary__row">
                                        <span>Subtotal</span>
                                        <span>Rp. {{ number_format($subtotal, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="order-summary__row order-summary__total">
                                        <span>TOTAL</span>
                                        <span>Rp. {{ number_format($total, 0, ',', '.') }}</span>
                                    </div>

                                    <button type="submit" form="checkoutForm" class="btn-place-order" id="submitBtn">
                                        <i class="fa fa-check-circle me-2" aria-hidden="true"></i>Place Order
                                    </button>

                                    <a href="{{ route('cart') }}" class="btn-continue">
                                        <i class="fa fa-arrow-left me-2" aria-hidden="true"></i> Back to Cart
                                    </a>

                                    {{-- Trust badges --}}
                                    <div class="cart-trust mt-4">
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
                            </div>

                        </div>
                    </section>

                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Payment method selection only — submit guard ada di frontend.js
                const paymentMethods = document.querySelectorAll('.payment-method');
                paymentMethods.forEach(m => {
                    m.addEventListener('click', function() {
                        paymentMethods.forEach(x => x.classList.remove('active'));
                        this.classList.add('active');
                        const r = this.querySelector('input[type="radio"]');
                        if (r) r.checked = true;
                    });
                });
            });
        </script>
    @endpush
@endsection
