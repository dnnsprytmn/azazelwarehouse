@extends('layouts.app')

@section('title', 'Order Berhasil - AzazeL Warehouse')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-content">

                    <div class="heading-section">
                        <h4><em>Checkout</em> Berhasil</h4>
                    </div>

                    <div class="success-section products-section">

                        <div class="success-icon">
                            <i class="fa fa-check-circle" aria-hidden="true"></i>
                        </div>

                        <h2>Thank You for <em>Your Order!</em></h2>
                        <p class="subtitle">Your order has been placed successfully.</p>

                        <div class="order-card">
                            <div class="order-row">
                                <span class="label">Order Number</span>
                                <span class="value"><strong>#{{ $order->order_number }}</strong></span>
                            </div>
                            <div class="order-row">
                                <span class="label">Order Date</span>
                                <span
                                    class="value">{{ $order->created_at->locale('id')->isoFormat('dddd, D MMMM YYYY HH:mm') }}</span>
                            </div>
                            <div class="order-row">
                                <span class="label">Total</span>
                                <span class="value" style="color:#ec6090;font-weight:700;">Rp.
                                    {{ number_format($order->total, 0, ',', '.') }}</span>
                            </div>
                            <div class="order-row">
                                <span class="label">Status</span>
                                <span class="value">
                                    <span class="badge-status {{ $order->status }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </span>
                            </div>
                            <div class="order-row">
                                <span class="label">Payment</span>
                                <span class="value">
                                    <span class="badge-status {{ $order->payment_status }}">
                                        {{ ucfirst($order->payment_status) }}
                                    </span>
                                </span>
                            </div>
                            <div class="order-row">
                                <span class="label">Method</span>
                                <span
                                    class="value">{{ ucfirst(str_replace('_', ' ', $order->payment_method ?? '-')) }}</span>
                            </div>
                        </div>

                        <div class="email-info">
                            <i class="fa fa-envelope" aria-hidden="true"></i>
                            Confirmation email sent to <strong>{{ $order->customer_email }}</strong>
                        </div>

                        <div class="btn-group-action">
                            <a href="{{ route('invoice', $order->id) }}" class="btn-action btn-primary" target="_blank"
                                rel="noopener">
                                <i class="fa fa-file-text" aria-hidden="true"></i> View Invoice
                            </a>
                            <a href="{{ route('home') }}" class="btn-action btn-secondary">
                                <i class="fa fa-home" aria-hidden="true"></i> Kembali
                            </a>
                            <a href="{{ route('shop.all') }}" class="btn-action btn-success">
                                <i class="fa fa-shopping-bag" aria-hidden="true"></i> Shop More
                            </a>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
