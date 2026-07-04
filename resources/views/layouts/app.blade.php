<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'AzazeL Warehouse - Thrift & Streetwear Store')">

    <title>@yield('title', 'AzazeL Warehouse')</title>

    <link rel="icon" type="image/png" href="{{ url('assets/logo/1.png') }}">
    <link rel="apple-touch-icon" href="{{ url('assets/logo/1.png') }}">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- Bootstrap -->
    <link href="{{ asset('template_web/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ asset('template_web/assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('template_web/assets/css/templatemo-cyborg-gaming.css') }}">
    <link rel="stylesheet" href="{{ asset('template_web/assets/css/owl.css') }}">
    <link rel="stylesheet" href="{{ asset('template_web/assets/css/animate.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css">
    <link rel="stylesheet" href="{{ asset('template_web/assets/css/header-fix.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/frontend.css') }}">

    @stack('styles')
</head>

<body>

    <!-- Preloader -->
    <div id="js-preloader" class="js-preloader" role="status" aria-label="Loading...">
        <div class="preloader-inner">
            <span class="dot"></span>
            <div class="dots" aria-hidden="true">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header class="header-area header-sticky" role="banner">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav" aria-label="Main navigation">
                        <!-- Logo -->
                        <a href="{{ route('home') }}" class="logo" aria-label="AzazeL Warehouse - Home">
                            <h4>AZAZELWAREHOUSE</h4>
                        </a>

                        <!-- Search -->
                        <div class="search-input" role="search">
                            <form id="search" action="{{ route('home') }}" method="GET"
                                aria-label="Search products">
                                <label for="searchInput" class="visually-hidden">Search products</label>
                                <input type="text" id="searchInput" placeholder="Search products..." name="search"
                                    value="{{ request('search') }}">
                                <button type="submit" aria-label="Submit search">
                                    <i class="fa fa-search" aria-hidden="true"></i>
                                </button>
                            </form>
                        </div>

                        <!-- Nav Menu -->
                        <ul class="nav" role="menubar">
                            <li role="none"><a href="{{ route('home') }}"
                                    class="{{ request()->routeIs('home') ? 'active' : '' }}" role="menuitem"
                                    aria-current="{{ request()->routeIs('home') ? 'page' : 'false' }}">Home</a></li>
                            <li role="none"><a href="{{ route('shop.all') }}"
                                    class="{{ request()->routeIs('shop.*') ? 'active' : '' }}" role="menuitem"
                                    aria-current="{{ request()->routeIs('shop.*') ? 'page' : 'false' }}">Shop</a></li>
                            <li role="none"><a href="{{ route('about') }}"
                                    class="{{ request()->routeIs('about') ? 'active' : '' }}" role="menuitem"
                                    aria-current="{{ request()->routeIs('about') ? 'page' : 'false' }}">About</a></li>
                            <li role="none"><a href="{{ route('contact') }}"
                                    class="{{ request()->routeIs('contact') ? 'active' : '' }}" role="menuitem"
                                    aria-current="{{ request()->routeIs('contact') ? 'page' : 'false' }}">Contact</a>
                            </li>
                            <li role="none">
                                <a href="{{ route('track.order') }}"
                                    class="{{ request()->routeIs('track.order') ? 'active' : '' }}" role="menuitem"
                                    aria-current="{{ request()->routeIs('track.order') ? 'page' : 'false' }}">
                                    <i class="fa fa-search-location me-1" aria-hidden="true"></i> Track Order
                                </a>
                            </li>
                            <li class="cart-item" role="none">
                                <a href="{{ route('cart') }}" id="cartBtn" class="cart-active" role="menuitem"
                                    aria-label="Shopping cart">
                                    <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                                    <span class="cart-text">Cart</span>
                                    <span class="cart-badge" id="cartBadge" aria-live="polite"
                                        aria-label="Cart items count">0</span>
                                    <span class="cart-dot" id="cartDot" aria-hidden="true"></span>
                                </a>
                            </li>
                        </ul>

                        <button class="menu-trigger" aria-label="Toggle mobile menu" aria-expanded="false">
                            <span>Menu</span>
                        </button>
                    </nav>
                </div>
            </div>
        </div>
    </header>

    <!-- Toast Notifications -->
    <div class="toast-container" id="toastContainer" aria-live="polite" aria-atomic="true"></div>

    <!-- Main Content -->
    <main id="main-content">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer role="contentinfo">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <p>Copyright &copy; {{ date('Y') }} <a href="{{ route('home') }}">AzazeL Warehouse</a>. All
                        rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="{{ asset('template_web/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('template_web/vendor/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('template_web/assets/js/isotope.min.js') }}"></script>
    <script src="{{ asset('template_web/assets/js/owl-carousel.js') }}"></script>
    <script src="{{ asset('template_web/assets/js/tabs.js') }}"></script>
    <script src="{{ asset('template_web/assets/js/popup.js') }}"></script>
    <script src="{{ asset('template_web/assets/js/custom.js') }}"></script>
    <script src="{{ asset('assets/js/frontend.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Sticky Header
            const header = document.querySelector('.header-area');
            if (header) {
                window.addEventListener('scroll', function() {
                    header.classList.toggle('background-header', window.scrollY > 10);
                });
            }

            // Cart Badge
            const cartBtn = document.getElementById('cartBtn');
            const cartBadge = document.getElementById('cartBadge');
            const cartDot = document.getElementById('cartDot');

            function isMobile() {
                return window.innerWidth <= 992;
            }

            function updateCartState(count) {
                cartBadge.textContent = count;
                const mobile = isMobile();

                if (count > 0) {
                    if (!mobile) {
                        cartDot.classList.add('show');
                        cartBadge.classList.remove('has-items');
                    } else {
                        cartDot.classList.remove('show');
                        cartBadge.classList.add('has-items');
                    }
                    cartBtn.classList.add('cart-has-items');
                    cartBadge.classList.remove('bounce');
                    void cartBadge.offsetWidth;
                    cartBadge.classList.add('bounce');
                } else {
                    cartDot.classList.remove('show');
                    cartBtn.classList.remove('cart-has-items');
                    cartBadge.classList.remove('has-items');
                }
                cartBadge.textContent = count;
            }

            function getCartCount() {
                fetch('{{ route('cart.count') }}')
                    .then(r => r.json())
                    .then(data => updateCartState(data.count || 0))
                    .catch(() => updateCartState(parseInt(cartBadge.textContent) || 0));
            }

            getCartCount();

            let resizeTimer;
            window.addEventListener('resize', function() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(() => updateCartState(parseInt(cartBadge.textContent) || 0), 250);
            });

            // Intercept fetch to update cart on mutations
            const originalFetch = window.fetch;
            window.fetch = function(...args) {
                return originalFetch.apply(this, args).then(function(response) {
                    const url = args[0];
                    if (typeof url === 'string' && (url.includes('add-to-cart') || url.includes(
                            'update-cart') || url.includes('remove-from-cart'))) {
                        setTimeout(getCartCount, 300);
                    }
                    return response;
                });
            };

            document.addEventListener('cartUpdated', getCartCount);
            document.addEventListener('visibilitychange', function() {
                if (!document.hidden) setTimeout(getCartCount, 500);
            });
            window.addEventListener('popstate', function() {
                setTimeout(getCartCount, 500);
            });
        });
    </script>

    <script>
        /* ===== Toast Notification System ===== */
        class Toast {
            static show({
                title = '',
                message = '',
                type = 'success',
                duration = 4000,
                emoji = null
            } = {}) {
                const container = document.getElementById('toastContainer');
                if (!container) return null;

                const emojiMap = {
                    success: '🎉',
                    error: '❌',
                    info: 'ℹ️',
                    warning: '⚠️'
                };
                const icon = emoji || emojiMap[type] || '📢';

                const toast = document.createElement('div');
                toast.className = `toast-item toast-${type}`;
                toast.setAttribute('role', 'alert');
                toast.setAttribute('aria-live', 'assertive');
                toast.innerHTML = `
            <div class="toast-emoji" aria-hidden="true">${icon}</div>
            <div class="toast-content">
                <div class="toast-title">${title}</div>
                <div class="toast-message">${message}</div>
            </div>
            <button class="toast-close" onclick="this.closest('.toast-item').remove()" aria-label="Close notification">
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>
            <div class="toast-progress" aria-hidden="true"></div>
        `;

                container.appendChild(toast);
                requestAnimationFrame(() => toast.classList.add('show'));
                setTimeout(() => Toast.remove(toast), duration);
                return toast;
            }

            static remove(toast) {
                toast.classList.remove('show');
                toast.classList.add('hide');
                setTimeout(() => toast.parentNode && toast.remove(), 500);
            }

            static success(title, message, duration = 4000) {
                return this.show({
                    title,
                    message,
                    type: 'success',
                    duration
                });
            }
            static error(title, message, duration = 4000) {
                return this.show({
                    title,
                    message,
                    type: 'error',
                    duration
                });
            }
            static info(title, message, duration = 4000) {
                return this.show({
                    title,
                    message,
                    type: 'info',
                    duration
                });
            }
            static warning(title, message, duration = 4000) {
                return this.show({
                    title,
                    message,
                    type: 'warning',
                    duration
                });
            }

            static cartAdd(productName, quantity = 1, duration = 3500) {
                return this.show({
                    title: 'Added to Cart!',
                    message: `<span class="toast-product">${productName}</span> &times; ${quantity} added to your cart`,
                    type: 'success',
                    duration,
                    emoji: '🛒'
                });
            }
            static cartRemove(productName, duration = 3500) {
                return this.show({
                    title: 'Removed from Cart',
                    message: `<span class="toast-product">${productName}</span> removed from your cart`,
                    type: 'info',
                    duration,
                    emoji: '🗑️'
                });
            }
            static cartUpdate(productName, quantity, duration = 3000) {
                return this.show({
                    title: 'Cart Updated',
                    message: `<span class="toast-product">${productName}</span> quantity updated to ${quantity}`,
                    type: 'info',
                    duration,
                    emoji: '🔄'
                });
            }
        }

        // Flash session messages → Toast
        document.addEventListener('DOMContentLoaded', function() {
            @if (session('toast'))
                @php $toast = session('toast'); @endphp
                @if ($toast['type'] == 'cart_add')
                    Toast.cartAdd('{{ $toast['product'] }}', {{ $toast['quantity'] ?? 1 }});
                @elseif ($toast['type'] == 'cart_remove')
                    Toast.cartRemove('{{ $toast['product'] }}');
                @elseif ($toast['type'] == 'cart_update')
                    Toast.cartUpdate('{{ $toast['product'] }}', {{ $toast['quantity'] ?? 1 }});
                @endif
            @endif
            @if (session('success'))
                Toast.success('✅ Success!', '{{ session('success') }}');
            @endif
            @if (session('error'))
                Toast.error('Error!', '{{ session('error') }}');
            @endif
            @if (session('info'))
                Toast.info('Info', '{{ session('info') }}');
            @endif
            @if (session('warning'))
                Toast.warning('Warning', '{{ session('warning') }}');
            @endif
        });
    </script>

    @stack('scripts')
</body>

</html>
