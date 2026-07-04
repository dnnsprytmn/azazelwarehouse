@extends('layouts.app')

@section('title', 'Contact Us - AzazeL Warehouse')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-content">

                    <div class="heading-section">
                        <h4><em>Hubungi</em> Kami</h4>
                    </div>

                    <section class="contact-section" aria-label="Contact Us">

                        {{-- Info Cards --}}
                        <div class="contact-info">
                            <div class="info-item">
                                <i class="fa fa-map-marker-alt" aria-hidden="true"></i>
                                <h5>Address</h5>
                                <address>
                                    Jl. Ampera Komp. Graha Ampera Permai No. 22<br>
                                    Kalimantan Barat, Indonesia
                                </address>
                            </div>
                            <div class="info-item">
                                <i class="fa fa-envelope" aria-hidden="true"></i>
                                <h5>Email</h5>
                                <p>
                                    <a href="mailto:thriftntrend1502@gmail.com">thriftntrend1502@gmail.com</a><br>
                                    <a href="mailto:dpriyatman@gmail.com">dpriyatman@gmail.com</a>
                                </p>
                            </div>
                            <div class="info-item">
                                <i class="fa fa-phone" aria-hidden="true"></i>
                                <h5>Phone</h5>
                                <p>
                                    <a href="tel:+6289694034079">+62 89694034079</a><br>
                                    <a href="tel:+6285190076699">+62 85190076699</a>
                                </p>
                            </div>
                            <div class="info-item">
                                <i class="fa fa-clock" aria-hidden="true"></i>
                                <h5>Working Hours</h5>
                                <p>Everyday: 24 Jam<br>Selalu siap melayani.</p>
                            </div>
                        </div>

                        {{-- Flash Messages --}}
                        @if (session('success'))
                            <div class="alert-custom alert-success" role="alert">
                                <i class="fa fa-check-circle me-2" aria-hidden="true"></i>
                                {{ session('success') }}
                            </div>
                        @endif
                        @if (session('error'))
                            <div class="alert-custom alert-danger" role="alert">
                                <i class="fa fa-exclamation-circle me-2" aria-hidden="true"></i>
                                {{ session('error') }}
                            </div>
                        @endif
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

                        {{-- Form --}}
                        <div class="contact-form-wrapper">
                            <div class="row g-4">
                                <div class="col-lg-7">
                                    <h4 class="mb-4"><em>Send Us</em> a Message</h4>

                                    <form action="{{ route('contact.send') }}" method="POST" novalidate>
                                        @csrf

                                        <div class="form-group">
                                            <label for="name">Full Name <span class="required">*</span></label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                                id="name" name="name" value="{{ old('name') }}"
                                                placeholder="Enter your full name" autocomplete="name" required>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="email">Email <span class="required">*</span></label>
                                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                                id="email" name="email" value="{{ old('email') }}"
                                                placeholder="Enter your email" autocomplete="email" required>
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="subject">Subject <span class="required">*</span></label>
                                            <input type="text"
                                                class="form-control @error('subject') is-invalid @enderror" id="subject"
                                                name="subject" value="{{ old('subject') }}"
                                                placeholder="What is this about?" required>
                                            @error('subject')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="message">Message <span class="required">*</span></label>
                                            <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" rows="5"
                                                placeholder="Write your message here..." required>{{ old('message') }}</textarea>
                                            @error('message')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <button type="submit" class="btn-submit">
                                            <i class="fa fa-paper-plane me-2" aria-hidden="true"></i>Send Message
                                        </button>
                                    </form>
                                </div>

                                <aside class="col-lg-5">
                                    <div class="contact-info-box">
                                        <h5><i class="fa fa-info-circle me-2" style="color:#ec6090;"
                                                aria-hidden="true"></i>Information</h5>
                                        <p>We'd love to hear from you. Fill out the form or reach us through the contact
                                            information.</p>
                                        <hr class="contact-divider">
                                        <ul class="list-unstyled contact-info-list">
                                            <li><i class="fa fa-reply me-2" style="color:#ec6090;"
                                                    aria-hidden="true"></i>Response within 24 hours</li>
                                            <li><i class="fa fa-lock me-2" style="color:#ec6090;"
                                                    aria-hidden="true"></i>Your data is safe with us</li>
                                            <li><i class="fa fa-smile me-2" style="color:#ec6090;"
                                                    aria-hidden="true"></i>We're here to help!</li>
                                        </ul>
                                    </div>
                                </aside>
                            </div>
                        </div>

                        {{-- Map --}}
                        <div class="map-section">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521260485283!2d106.828561!3d-6.208484!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5397e2c8b2d%3A0x6f5c5b5c5b5c5b5c!2sJakarta!5e0!3m2!1sen!2sid!4v1700000000000"
                                allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                                title="Our Location">
                            </iframe>
                        </div>

                        {{-- Social --}}
                        <div class="social-section">
                            <h4>Connect With Us</h4>
                            <p class="social-subtitle">Follow us for updates and promotions.</p>
                            <nav class="social-links" aria-label="Social media links">
                                <a href="#" class="facebook" aria-label="Facebook"><i class="fab fa-facebook-f"
                                        aria-hidden="true"></i></a>
                                <a href="#" class="twitter" aria-label="Twitter"><i class="fab fa-twitter"
                                        aria-hidden="true"></i></a>
                                <a href="#" class="instagram" aria-label="Instagram"><i class="fab fa-instagram"
                                        aria-hidden="true"></i></a>
                                <a href="#" class="youtube" aria-label="YouTube"><i class="fab fa-youtube"
                                        aria-hidden="true"></i></a>
                                <a href="#" class="whatsapp" aria-label="WhatsApp"><i class="fab fa-whatsapp"
                                        aria-hidden="true"></i></a>
                                <a href="#" class="tiktok" aria-label="TikTok"><i class="fab fa-tiktok"
                                        aria-hidden="true"></i></a>
                            </nav>
                        </div>

                    </section>

                </div>
            </div>
        </div>
    </div>
@endsection
