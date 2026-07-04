<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo $__env->yieldContent('title', 'Admin Dashboard'); ?> — AzazeL Warehouse</title>

    <link rel="icon" type="image/png" href="<?php echo e(url('assets/logo/1.png')); ?>">
    <link rel="apple-touch-icon" href="<?php echo e(url('assets/logo/1.png')); ?>">
    <link href="<?php echo e(url('template_admin/css/styles.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('assets/css/admin.css')); ?>" rel="stylesheet">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous" defer></script>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body class="sb-nav-fixed">

    <!-- ===== TOP NAVIGATION ===== -->
    <header role="banner">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark" aria-label="Top navigation">
            <!-- Brand -->
            <div class="d-none d-md-block ms-3">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-decoration-none">
                    <span class="fw-bold text-white" style="font-size:15px;letter-spacing:1px;">
                        AZAZEL<span style="color:#ec6090;">WAREHOUSE</span>
                    </span>
                </a>
            </div>

            <!-- Sidebar Toggle + Mobile Search -->
            <div class="d-flex align-items-center ms-2">
                <button class="btn btn-link btn-lg me-2" id="sidebarToggle" aria-label="Toggle sidebar"
                    aria-expanded="false" aria-controls="layoutSidenav_nav">
                    <i class="fas fa-bars" aria-hidden="true"></i>
                </button>
                <button class="mobile-search-toggle" onclick="toggleMobileSearch()" aria-label="Open search"
                    aria-haspopup="dialog">
                    <i class="fas fa-search" aria-hidden="true"></i>
                </button>
            </div>

            <!-- Desktop Search + User Dropdown -->
            <div class="d-flex align-items-center ms-auto">

                <!-- Desktop Search -->
                <div class="d-none d-md-inline-block search-container me-2 me-lg-3" role="search">
                    <label for="navbarSearch" class="visually-hidden">Search products</label>
                    <i class="fas fa-search search-icon" aria-hidden="true"></i>
                    <input class="form-control" type="search" id="navbarSearch" placeholder="Search products..."
                        autocomplete="off" oninput="handleSearch(this.value)" aria-label="Search products"
                        aria-autocomplete="list" aria-controls="searchResults">
                    <button class="clear-btn" id="clearSearchBtn" onclick="clearSearch()" aria-label="Clear search">
                        <i class="fas fa-times-circle" aria-hidden="true"></i>
                    </button>
                    <div class="search-results" id="searchResults" role="listbox" aria-label="Search results">
                        <div class="search-loading" id="searchLoading" aria-live="polite">
                            <i class="fas fa-spinner fa-spin fa-2x" aria-hidden="true"></i>
                            <p class="mt-2">Searching...</p>
                        </div>
                        <div id="searchResultContent"></div>
                    </div>
                </div>

                <!-- User Dropdown -->
                <ul class="navbar-nav" role="none">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false" aria-haspopup="true">
                            <i class="fas fa-user-circle fa-fw me-1" aria-hidden="true"></i>
                            <span class="d-none d-sm-inline"><?php echo e(Auth::guard('admin')->user()->name ?? 'Admin'); ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-label="User menu">
                            <li>
                                <a class="dropdown-item" href="<?php echo e(route('admin.profile.edit')); ?>">
                                    <i class="fas fa-user-circle me-2" aria-hidden="true"></i>Profile
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form method="POST" action="<?php echo e(route('admin.logout')); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt me-2" aria-hidden="true"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <!-- ===== MOBILE SEARCH DIALOG ===== -->
    <div class="mobile-search-modal" id="mobileSearchModal" role="dialog" aria-modal="true"
        aria-label="Search products">
        <div class="search-header">
            <button class="close-btn" onclick="toggleMobileSearch()" aria-label="Close search">
                <i class="fas fa-arrow-left" aria-hidden="true"></i>
            </button>
            <div class="search-input-wrapper" role="search">
                <label for="mobileSearchInput" class="visually-hidden">Search products</label>
                <input type="search" id="mobileSearchInput" placeholder="Search products..." autocomplete="off"
                    oninput="handleMobileSearch(this.value)" aria-autocomplete="list"
                    aria-controls="mobileResultContent">
                <button class="clear-mobile-btn" id="clearMobileBtn" onclick="clearMobileSearch()"
                    aria-label="Clear search">
                    <i class="fas fa-times-circle" aria-hidden="true"></i>
                </button>
            </div>
        </div>
        <div class="mobile-results" id="mobileResults" aria-live="polite">
            <div class="search-loading" id="mobileSearchLoading">
                <i class="fas fa-spinner fa-spin fa-2x" aria-hidden="true"></i>
                <p class="mt-2">Searching...</p>
            </div>
            <div id="mobileResultContent" role="listbox">
                <div class="no-result">
                    <i class="fas fa-search fa-3x mb-3 d-block" aria-hidden="true"></i>
                    <p>Type at least 2 characters to start searching</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== LAYOUT WRAPPER ===== -->
    <div id="layoutSidenav">

        <!-- Sidebar -->
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion" aria-label="Sidebar navigation">
                <div class="sb-sidenav-menu">
                    <div class="nav">

                        
                        <div class="sidebar-brand">
                            <i class="fas fa-store me-2" aria-hidden="true"></i>
                            <span>ADMIN PANEL</span>
                        </div>

                        <p class="sb-sidenav-menu-heading">Core</p>

                        <a class="nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>"
                            href="<?php echo e(route('admin.dashboard')); ?>"
                            aria-current="<?php echo e(request()->routeIs('admin.dashboard') ? 'page' : 'false'); ?>">
                            <span class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"
                                    aria-hidden="true"></i></span>
                            Dashboard
                        </a>

                        <?php if(in_array(auth('admin')->user()->role, ['super_admin', 'admin'])): ?>
                            <p class="sb-sidenav-menu-heading">Management</p>
                            <a class="nav-link <?php echo e(request()->routeIs('admin.products.*') ? 'active' : ''); ?>"
                                href="<?php echo e(route('admin.products.index')); ?>"
                                aria-current="<?php echo e(request()->routeIs('admin.products.*') ? 'page' : 'false'); ?>">
                                <span class="sb-nav-link-icon"><i class="fas fa-box" aria-hidden="true"></i></span>
                                Products
                            </a>
                        <?php endif; ?>

                        <?php if(in_array(auth('admin')->user()->role, ['super_admin', 'admin', 'manager'])): ?>
                            <a class="nav-link <?php echo e(request()->routeIs('admin.orders.*') ? 'active' : ''); ?>"
                                href="<?php echo e(route('admin.orders.index')); ?>"
                                aria-current="<?php echo e(request()->routeIs('admin.orders.*') ? 'page' : 'false'); ?>">
                                <span class="sb-nav-link-icon"><i class="fas fa-shopping-cart"
                                        aria-hidden="true"></i></span>
                                Orders
                            </a>
                        <?php endif; ?>

                        <?php if(auth('admin')->user()->role === 'super_admin'): ?>
                            <a class="nav-link <?php echo e(request()->routeIs('admin.admins.*') ? 'active' : ''); ?>"
                                href="<?php echo e(route('admin.admins.index')); ?>"
                                aria-current="<?php echo e(request()->routeIs('admin.admins.*') ? 'page' : 'false'); ?>">
                                <span class="sb-nav-link-icon"><i class="fas fa-users-cog"
                                        aria-hidden="true"></i></span>
                                Admins
                            </a>
                        <?php endif; ?>

                        <?php if(in_array(auth('admin')->user()->role, ['super_admin', 'admin', 'manager'])): ?>
                            <a class="nav-link <?php echo e(request()->routeIs('admin.customers.*') ? 'active' : ''); ?>"
                                href="<?php echo e(route('admin.customers.index')); ?>"
                                aria-current="<?php echo e(request()->routeIs('admin.customers.*') ? 'page' : 'false'); ?>">
                                <span class="sb-nav-link-icon"><i class="fas fa-users" aria-hidden="true"></i></span>
                                Customers
                            </a>
                        <?php endif; ?>

                        <?php if(in_array(auth('admin')->user()->role, ['super_admin', 'admin'])): ?>
                            <p class="sb-sidenav-menu-heading">Reports & Revenue</p>

                            <a class="nav-link <?php echo e(request()->routeIs('admin.revenue.*') ? 'active' : ''); ?>"
                                href="<?php echo e(route('admin.revenue.index')); ?>"
                                aria-current="<?php echo e(request()->routeIs('admin.revenue.*') ? 'page' : 'false'); ?>">
                                <span class="sb-nav-link-icon"><i class="fas fa-money-bill-wave"
                                        aria-hidden="true"></i></span>
                                Revenue
                            </a>

                            <a class="nav-link <?php echo e(request()->routeIs('admin.reports.*') ? 'active' : ''); ?> collapsed"
                                href="#" data-bs-toggle="collapse" data-bs-target="#collapseReports"
                                aria-expanded="<?php echo e(request()->routeIs('admin.reports.*') ? 'true' : 'false'); ?>"
                                aria-controls="collapseReports">
                                <span class="sb-nav-link-icon"><i class="fas fa-chart-line"
                                        aria-hidden="true"></i></span>
                                Reports
                                <span class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"
                                        aria-hidden="true"></i></span>
                            </a>
                            <div class="collapse <?php echo e(request()->routeIs('admin.reports.*') ? 'show' : ''); ?>"
                                id="collapseReports" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav" aria-label="Reports submenu">
                                    <a class="nav-link <?php echo e(request()->routeIs('admin.reports.sales') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('admin.reports.sales')); ?>">
                                        <i class="fas fa-chart-bar me-2" aria-hidden="true"></i>Sales
                                    </a>
                                    <a class="nav-link <?php echo e(request()->routeIs('admin.reports.products') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('admin.reports.products')); ?>">
                                        <i class="fas fa-box me-2" aria-hidden="true"></i>Products
                                    </a>
                                    <a class="nav-link <?php echo e(request()->routeIs('admin.reports.customers') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('admin.reports.customers')); ?>">
                                        <i class="fas fa-users me-2" aria-hidden="true"></i>Customers
                                    </a>
                                </nav>
                            </div>
                        <?php endif; ?>

                        <p class="sb-sidenav-menu-heading">Account</p>
                        <a class="nav-link <?php echo e(request()->routeIs('admin.profile.*') ? 'active' : ''); ?>"
                            href="<?php echo e(route('admin.profile.edit')); ?>"
                            aria-current="<?php echo e(request()->routeIs('admin.profile.*') ? 'page' : 'false'); ?>">
                            <span class="sb-nav-link-icon"><i class="fas fa-user" aria-hidden="true"></i></span>
                            Profile
                        </a>
                        <a class="nav-link" href="<?php echo e(route('home')); ?>" target="_blank" rel="noopener">
                            <span class="sb-nav-link-icon"><i class="fas fa-external-link-alt"
                                    aria-hidden="true"></i></span>
                            View Website
                        </a>

                    </div>
                </div>

                <footer class="sb-sidenav-footer">
                    <div class="small">Logged in as:</div>
                    <strong><?php echo e(Auth::guard('admin')->user()->name ?? 'Admin User'); ?></strong>
                    <div class="mt-1">
                        <span class="badge bg-secondary">
                            <?php echo e(ucfirst(str_replace('_', ' ', Auth::guard('admin')->user()->role ?? 'admin'))); ?>

                        </span>
                    </div>
                </footer>
            </nav>
        </div>

        <!-- Main Content -->
        <div id="layoutSidenav_content">
            <main id="main-content" tabindex="-1" role="main">
                <?php if(session('success')): ?>
                    <div class="container-fluid px-4 pt-3">
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2" aria-hidden="true"></i>
                            <?php echo e(session('success')); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if(session('error')): ?>
                    <div class="container-fluid px-4 pt-3">
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2" aria-hidden="true"></i>
                            <?php echo e(session('error')); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if(session('warning')): ?>
                    <div class="container-fluid px-4 pt-3">
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2" aria-hidden="true"></i>
                            <?php echo e(session('warning')); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if(session('info')): ?>
                    <div class="container-fluid px-4 pt-3">
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <i class="fas fa-info-circle me-2" aria-hidden="true"></i>
                            <?php echo e(session('info')); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    </div>
                <?php endif; ?>
                <?php echo $__env->yieldContent('content'); ?>
            </main>

            <footer class="py-4 bg-light mt-auto" role="contentinfo">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small flex-wrap gap-2">
                        <p class="text-muted mb-0">Copyright &copy; <?php echo e(date('Y')); ?> AzazeL Warehouse Admin Panel
                        </p>
                        <nav aria-label="Footer links">
                            <a href="#">Privacy Policy</a>
                            <span aria-hidden="true">&nbsp;&middot;&nbsp;</span>
                            <a href="#">Terms &amp; Conditions</a>
                        </nav>
                    </div>
                </div>
            </footer>
        </div>

    </div><!-- /#layoutSidenav -->

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>

    <script>
        (function() {
            // Sidebar toggle
            const sidebarToggle = document.getElementById('sidebarToggle');
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function() {
                    const toggled = document.body.classList.toggle('sb-sidenav-toggled');
                    this.setAttribute('aria-expanded', toggled ? 'true' : 'false');
                });
            }

            // DataTable
            if (document.getElementById('datatablesSimple')) {
                new simpleDatatables.DataTable('#datatablesSimple');
            }

            // ===== Search =====
            let searchTimeout = null;

            const searchInput = document.getElementById('navbarSearch');
            const searchResults = document.getElementById('searchResults');
            const searchLoading = document.getElementById('searchLoading');
            const searchResultContent = document.getElementById('searchResultContent');
            const clearBtn = document.getElementById('clearSearchBtn');

            const mobileSearchInput = document.getElementById('mobileSearchInput');
            const mobileResults = document.getElementById('mobileResults');
            const mobileSearchLoading = document.getElementById('mobileSearchLoading');
            const mobileResultContent = document.getElementById('mobileResultContent');
            const clearMobileBtn = document.getElementById('clearMobileBtn');

            function highlightText(text, query) {
                let result = text;
                query.split(' ').forEach(word => {
                    if (word.length > 2) {
                        const re = new RegExp(word.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'), 'gi');
                        result = result.replace(re, m => `<mark class="highlight">${m}</mark>`);
                    }
                });
                return result;
            }

            function buildResults(data, query, onClickCb) {
                if (data.length === 0) {
                    return `<div class="no-result"><i class="fas fa-search fa-2x mb-2 d-block" aria-hidden="true"></i>No products found for "<strong>${query}</strong>"</div>`;
                }
                let html = data.map(p => `
            <a href="<?php echo e(route('admin.products.index')); ?>?search=${encodeURIComponent(p.name)}"
               class="result-item"
               role="option"
               ${onClickCb ? `onclick="${onClickCb}()"` : ''}>
                <img src="${p.image_url}" alt="${p.name}" width="48" height="48" loading="lazy">
                <div class="info">
                    <div class="name">${highlightText(p.name, query)}</div>
                    <div class="price">Rp ${parseFloat(p.price).toLocaleString('id-ID')}</div>
                </div>
                <span class="view-link" aria-hidden="true">View &rarr;</span>
            </a>
        `).join('');
                html +=
                    `<div class="search-more"><a href="<?php echo e(route('admin.products.index')); ?>?search=${encodeURIComponent(query)}" ${onClickCb ? `onclick="${onClickCb}()"` : ''}><i class="fas fa-arrow-right me-1" aria-hidden="true"></i>View all results for "${query}"</a></div>`;
                return html;
            }

            // --- Desktop ---
            window.handleSearch = function(query) {
                clearBtn.classList.toggle('show', query.length > 0);
                if (query.length < 2) {
                    searchResults.classList.remove('show');
                    return;
                }
                searchLoading.classList.add('show');
                searchResultContent.innerHTML = '';
                searchResults.classList.add('show');
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    fetch(`<?php echo e(route('admin.search.products')); ?>?query=${encodeURIComponent(query)}`)
                        .then(r => r.json())
                        .then(data => {
                            searchLoading.classList.remove('show');
                            searchResultContent.innerHTML = buildResults(data, query, null);
                        })
                        .catch(() => {
                            searchLoading.classList.remove('show');
                            searchResultContent.innerHTML =
                                `<div class="no-result text-danger"><i class="fas fa-exclamation-triangle fa-2x mb-2 d-block" aria-hidden="true"></i>Error searching products</div>`;
                        });
                }, 300);
            };

            window.clearSearch = function() {
                searchInput.value = '';
                clearBtn.classList.remove('show');
                searchResults.classList.remove('show');
                searchResultContent.innerHTML = '';
                searchInput.focus();
            };

            document.addEventListener('click', function(e) {
                const container = document.querySelector('.search-container');
                if (container && !container.contains(e.target)) searchResults.classList.remove('show');
            });

            if (searchInput) {
                searchInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') clearSearch();
                    if (e.key === 'Enter' && this.value.trim()) window.location.href =
                        `<?php echo e(route('admin.products.index')); ?>?search=${encodeURIComponent(this.value.trim())}`;
                });
            }

            // --- Mobile ---
            window.toggleMobileSearch = function() {
                const modal = document.getElementById('mobileSearchModal');
                const isOpen = modal.classList.toggle('show');
                document.body.style.overflow = isOpen ? 'hidden' : '';
                if (isOpen) setTimeout(() => mobileSearchInput.focus(), 300);
                else {
                    mobileSearchInput.value = '';
                    clearMobileBtn.classList.remove('show');
                    mobileResultContent.innerHTML =
                        `<div class="no-result"><i class="fas fa-search fa-3x mb-3 d-block" aria-hidden="true"></i><p>Type at least 2 characters to start searching</p></div>`;
                    mobileResults.classList.remove('show');
                }
            };

            window.handleMobileSearch = function(query) {
                clearMobileBtn.classList.toggle('show', query.length > 0);
                if (query.length < 2) {
                    mobileResultContent.innerHTML =
                        `<div class="no-result"><i class="fas fa-info-circle fa-2x mb-3 d-block" aria-hidden="true"></i><p>Type at least 2 characters to search</p></div>`;
                    return;
                }
                mobileSearchLoading.classList.add('show');
                mobileResultContent.innerHTML = '';
                mobileResults.classList.add('show');
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    fetch(`<?php echo e(route('admin.search.products')); ?>?query=${encodeURIComponent(query)}`)
                        .then(r => r.json())
                        .then(data => {
                            mobileSearchLoading.classList.remove('show');
                            mobileResultContent.innerHTML = buildResults(data, query,
                                'toggleMobileSearch');
                        })
                        .catch(() => {
                            mobileSearchLoading.classList.remove('show');
                            mobileResultContent.innerHTML =
                                `<div class="no-result text-danger"><i class="fas fa-exclamation-triangle fa-2x mb-2 d-block" aria-hidden="true"></i>Error searching products</div>`;
                        });
                }, 300);
            };

            window.clearMobileSearch = function() {
                mobileSearchInput.value = '';
                clearMobileBtn.classList.remove('show');
                mobileResultContent.innerHTML =
                    `<div class="no-result"><i class="fas fa-search fa-3x mb-3 d-block" aria-hidden="true"></i><p>Type at least 2 characters to start searching</p></div>`;
                mobileSearchInput.focus();
            };

            if (mobileSearchInput) {
                mobileSearchInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') clearMobileSearch();
                    if (e.key === 'Enter' && this.value.trim()) {
                        window.location.href =
                            `<?php echo e(route('admin.products.index')); ?>?search=${encodeURIComponent(this.value.trim())}`;
                        toggleMobileSearch();
                    }
                });
            }
        }());
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html>
<?php /**PATH D:\1\azazelwarehouse\resources\views/layouts/admin.blade.php ENDPATH**/ ?>