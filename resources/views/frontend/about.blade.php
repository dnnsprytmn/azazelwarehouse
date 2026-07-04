@extends('layouts.app')

@section('title', 'About Us - AzazeL Warehouse')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-content">

                    <div class="heading-section">
                        <h4><em>Tentang</em> Kami</h4>
                    </div>

                    {{-- About --}}
                    <section class="about-section" aria-label="About Us">
                        <div class="row align-items-center g-4">
                            <div class="col-lg-6">
                                <figure class="about-image mb-0">
                                    <img src="{{ asset('public/storage/products/1782013067_hoodie-off-white.jpg') }}"
                                        alt="AzazeL Warehouse"
                                        onerror="this.src='https://dummyimage.com/600x400/27292a/ec6090&text=About+Us'">
                                </figure>
                            </div>
                            <div class="col-lg-6">
                                <div class="about-content">
                                    <p>
                                        Founded in 2024, <strong>AzazeL Warehouse</strong> is dedicated to providing
                                        the best shopping experience. We believe in quality products,
                                        excellent customer service, and making online shopping accessible to everyone.
                                    </p>
                                    <p>
                                        Our team curates the best thrift & streetwear items and brings them
                                        directly to your doorstep.
                                    </p>

                                    <ul class="about-features" aria-label="Our features">
                                        <li class="feature-item">
                                            <i class="fa fa-truck" aria-hidden="true"></i>
                                            <div class="feature-text">
                                                <h5>Fast Shipping</h5>
                                                <span>Free shipping on orders over Rp. 100.000</span>
                                            </div>
                                        </li>
                                        <li class="feature-item">
                                            <i class="fa fa-shield-alt" aria-hidden="true"></i>
                                            <div class="feature-text">
                                                <h5>Secure Payment</h5>
                                                <span>100% secure transactions</span>
                                            </div>
                                        </li>
                                        <li class="feature-item">
                                            <i class="fa fa-undo" aria-hidden="true"></i>
                                            <div class="feature-text">
                                                <h5>Easy Returns</h5>
                                                <span>30-day return policy</span>
                                            </div>
                                        </li>
                                        <li class="feature-item">
                                            <i class="fa fa-headset" aria-hidden="true"></i>
                                            <div class="feature-text">
                                                <h5>24/7 Support</h5>
                                                <span>Dedicated customer service</span>
                                            </div>
                                        </li>
                                    </ul>

                                    <div class="main-button mt-3">
                                        <a href="{{ route('shop.all') }}">Explore Our Products</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Stats --}}
                    <section class="stats-section products-section" aria-label="Our Statistics">
                        <div class="heading-section">
                            <h4><em>Our</em> Statistics</h4>
                        </div>
                        <div class="stats-grid">
                            <div class="stat-item">
                                <i class="fa fa-shopping-bag" aria-hidden="true"></i>
                                <span class="stat-number" data-count="{{ $stats['total_orders'] }}">0</span>
                                <span class="stat-label">Total Orders</span>
                            </div>
                            <div class="stat-item">
                                <i class="fa fa-check-circle" aria-hidden="true"></i>
                                <span class="stat-number" data-count="{{ $stats['completed_orders'] }}">0</span>
                                <span class="stat-label">Completed Orders</span>
                            </div>
                            <div class="stat-item">
                                <i class="fa fa-users" aria-hidden="true"></i>
                                <span class="stat-number" data-count="{{ $stats['total_customers'] }}">0</span>
                                <span class="stat-label">Customers</span>
                            </div>
                            <div class="stat-item">
                                <i class="fa fa-box" aria-hidden="true"></i>
                                <span class="stat-number" data-count="{{ $stats['total_products'] }}">0</span>
                                <span class="stat-label">Active Products</span>
                            </div>
                        </div>
                    </section>

                    {{-- Team --}}
                    <section class="team-section products-section" aria-label="Our Team">
                        <div class="heading-section">
                            <h4><em>Our</em> Team</h4>
                        </div>
                        <div class="team-grid">
                            <div class="team-member">
                                <img src="{{ asset('template_web/assets/images/avatar-01.jpg') }}"
                                    alt="AzazeL — CEO & Founder"
                                    onerror="this.src='https://dummyimage.com/100x100/27292a/ec6090&text=A'">
                                <h5>AzazeL</h5>
                                <span>CEO &amp; Founder</span>
                                <nav class="social-links mt-3" aria-label="Social media">
                                    <a href="https://www.instagram.com/dnnsprytmn_" class="instagram" target="_blank"
                                        rel="noopener" aria-label="Instagram">
                                        <i class="fab fa-instagram" aria-hidden="true"></i>
                                    </a>
                                    <a href="https://www.tiktok.com/@dnnsprytmn_" class="tiktok" target="_blank"
                                        rel="noopener" aria-label="TikTok">
                                        <i class="fab fa-tiktok" aria-hidden="true"></i>
                                    </a>
                                    <a href="#" class="whatsapp" aria-label="WhatsApp">
                                        <i class="fab fa-whatsapp" aria-hidden="true"></i>
                                    </a>
                                </nav>
                            </div>
                        </div>
                    </section>

                </div>
            </div>
        </div>
    </div>
@endsection
