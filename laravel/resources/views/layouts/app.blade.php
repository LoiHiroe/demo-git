<!DOCTYPE html>
<html lang="en">

<head>
    <title>@yield('title', 'Zay Shop') - eCommerce</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="apple-touch-icon" href="{{ asset('zayshop_assets/img/apple-icon.png') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('zayshop_assets/img/favicon.ico') }}">

    <link rel="stylesheet" href="{{ asset('zayshop_assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('zayshop_assets/css/templatemo.css') }}">
    <link rel="stylesheet" href="{{ asset('zayshop_assets/css/custom.css') }}">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;700;900&display=swap">
    <link rel="stylesheet" href="{{ asset('zayshop_assets/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    @yield('styles')
</head>

<body>
    <!-- Start Navigation -->
    <nav class="navbar navbar-expand-lg bg-dark navbar-light d-none d-lg-block" id="templatemo_nav_top">
        <div class="container text-light">
            <div class="w-100 d-flex justify-content-between">
                <div>
                    <i class="fa fa-envelope mx-2"></i>
                    <a class="navbar-sm-brand text-light text-decoration-none" href="mailto:info@company.com">info@company.com</a>
                    <i class="fa fa-phone mx-2"></i>
                    <a class="navbar-sm-brand text-light text-decoration-none" href="tel:010-020-0340">010-020-0340</a>
                </div>
                <div>
                    @if (auth()->check())
                        <span class="text-light me-3">Welcome, <strong>{{ auth()->user()->username }}</strong></span>
                        <a class="text-light text-decoration-none" href="/profile">Profile</a>
                        <span class="text-light mx-2">|</span>
                        <a class="text-light text-decoration-none" href="#" onclick="logout()">Logout</a>
                    @else
                        <a class="text-light text-decoration-none me-3" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Login</a>
                        <a class="text-light text-decoration-none" href="#" data-bs-toggle="modal" data-bs-target="#registerModal">Register</a>
                    @endif
                        <a class="text-light" href="https://fb.com/templatemo" target="_blank" rel="sponsored"><i class="fab fa-facebook-f fa-sm fa-fw mx-2"></i></a>
                </div>
            </div>
        </div>
    </nav>

    <nav class="navbar navbar-expand-lg navbar-light shadow">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand text-success font-weight-bold fs-4" href="/">
                Zay
                <span class="bg-success rounded-pill text-white px-2 py-0">Shop</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#templatemo_main_navbar" aria-controls="templatemo_main_navbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="align-self-center collapse navbar-collapse flex-fill d-lg-flex justify-content-lg-between" id="templatemo_main_navbar">
                <div class="flex-fill">
                    <ul class="nav navbar-nav d-flex justify-content-start ps-0">
                        <li class="nav-item">
                            <a class="nav-link" href="/">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/shop">Shop</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/about">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/contact">Contact</a>
                        </li>
                    </ul>
                </div>
                <div class="navbar-nav">
                    <a class="nav-link" href="/cart">
                        <i class="fa fa-fw fa-cart-arrow-down me-1"></i> Cart
                    </a>
                </div>
            </div>
        </div>
    </nav>
    <!-- End Navigation -->

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Start Footer -->
    <footer class="bg-dark text-white text-center py-3 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-12 mb-2">
                    <p class="m-0">&copy; 2026 Zay Shop. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>
    <!-- End Footer -->

    <!-- Include Modals -->
    @include('modals.login')
    @include('modals.register')

    <!-- Bootstrap JS -->
    <script src="{{ asset('zayshop_assets/js/jquery-1.11.0.min.js') }}"></script>
    <script src="{{ asset('zayshop_assets/js/jquery-migrate-1.2.1.min.js') }}"></script>
    <script src="{{ asset('zayshop_assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('zayshop_assets/js/templatemo.js') }}"></script>
    <script src="{{ asset('zayshop_assets/js/custom.js') }}"></script>

    @yield('scripts')

    <script>
    function logout() {
        if (confirm('Are you sure you want to logout?')) {
            fetch('/logout', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(res => res.json())
            .then(data => window.location.href = data.redirect)
            .catch(err => console.error(err));
        }
    }
    </script>
</body>

</html>
