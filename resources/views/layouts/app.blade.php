<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Ahmad Zalloum </title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700;900&family=Poppins:wght@100;200;300;400;500;600;700;800;900&family=Raleway:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
    @stack('styles')
</head>

<body class="index-page d-flex flex-column min-vh-100">
<header id="header" class="header dark-background d-flex flex-column">
    <i class="header-toggle d-xl-none bi bi-list"></i>

    <div class="profile-img">
        <img src="{{ asset('assets/img/my-profile-img.jpg') }}" alt="" class="img-fluid rounded-circle">
    </div>

    <a href="{{ url('/') }}" class="logo d-flex align-items-center justify-content-center">
        <h1 class="sitename">Ahmad Zalloum</h1>
    </a>

    <div class="social-links text-center">
        <a href="https://www.instagram.com/zalloum.94/" class="instagram"><i class="bi bi-instagram"></i></a>
        <a href="https://github.com/zezo94" class="github"><i class="bi bi-github"></i></a>
        <a href="https://www.linkedin.com/in/ahmadzalloum" class="linkedin"><i class="bi bi-linkedin"></i></a>
        <a href="{{ asset('assets/CV22.pdf') }}" class="CV22"><i class="bi bi-file-earmark-text navicon"></i></a>
    </div>

    @php
        // نكشف إذا كنا في صفحات الأوث (تسجيل/دخول/إعادة تعيين)
        $isAuthView = request()->routeIs('login', 'register', 'password.*', 'verification.*');
    @endphp

    <nav id="navmenu" class="navmenu">
        {{-- صندوق حساب صغير أعلى القائمة عند تسجيل الدخول --}}
        @auth
            <div class="account-box p-3 mb-2 rounded" style="background: rgba(255,255,255,.04);">
                <div class="d-flex align-items-center gap-2">
                    <img
                        src="{{ method_exists(auth()->user(), 'getAvatarUrlAttribute') ? auth()->user()->avatar_url : asset('assets/img/my-profile-img.jpg') }}"
                        class="rounded-circle border" width="40" height="40" alt="avatar">
                    <div class="small">
                        <div class="fw-semibold text-white">{{ auth()->user()->name }}</div>
                        <div class="text-secondary">{{ auth()->user()->email }}</div>
                    </div>
                </div>
            </div>
        @endauth

        <ul>
            {{-- Public --}}
            <li class="mt-2 text-uppercase small px-3 text-secondary">Public</li>
            <li><a href="/#hero" class="{{ request()->is('/') ? 'active' : '' }}"><i class="bi bi-house navicon"></i> Home</a></li>
            <li><a href="/#about"><i class="bi bi-person navicon"></i> About</a></li>
            <li><a href="/#resume"><i class="bi bi-file-earmark-text navicon"></i> Resume</a></li>
            <li><a href="/#services"><i class="bi bi-hdd-stack navicon"></i> Services</a></li>
            <li><a href="/#contact"><i class="bi bi-envelope navicon"></i> Contact Us</a></li>

            {{-- Posts --}}
            <li class="mt-3 text-uppercase small px-3 text-secondary">Posts</li>
            <li><a href="{{ route('posts.index') }}"><i class="bi bi-card-text navicon"></i> All posts</a></li>
            @auth
                <li><a href="{{ route('posts.index', ['mine' => 1]) }}"><i class="bi bi-filter-square navicon"></i> Only mine</a></li>
                <li><a href="{{ route('posts.create') }}"><i class="bi bi-plus-square navicon"></i> New post</a></li>
            @endauth

            @auth
                {{-- My area --}}
                <li class="mt-3 text-uppercase small px-3 text-secondary">My</li>
                <li><a href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 navicon"></i> Dashboard</a></li>
                <li><a href="{{ route('profile.show') }}"><i class="bi bi-person navicon"></i> Profile</a></li>
                <li><a href="{{ route('profile.edit') }}"><i class="bi bi-pencil-square navicon"></i> Edit profile</a></li>

                {{-- Admin-only --}}
                @can('viewAny', \App\Models\User::class)
                    <li class="mt-3 text-uppercase small px-3 text-secondary">Admin</li>
                    <li><a href="{{ route('users.index') }}"><i class="bi bi-people navicon"></i> Users</a></li>
                    <li><a href="{{ route('users.archive') }}"><i class="bi bi-archive navicon"></i> Users archive</a></li>
                @endcan

                @can('viewAny', \App\Models\DeletionRequest::class)
                    <li><a href="{{ route('deletions.index') }}"><i class="bi bi-hourglass-split navicon"></i> Deletion requests</a></li>
                @endcan

                @can('viewAny', \App\Models\ActivityLog::class)
                    <li><a href="{{ route('logs.index') }}"><i class="bi bi-journal-text navicon"></i> Activity logs</a></li>
                @endcan

                {{-- Logout button --}}
                <li class="mt-3 px-3">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-danger btn-sm w-100"><i class="bi bi-box-arrow-right me-1"></i> Logout</button>
                    </form>
                </li>
            @else
                {{-- ضيف: نُظهر دخول/تسجيل --}}
                <li class="mt-3 text-uppercase small px-3 text-secondary">Account</li>
                <li><a href="{{ route('login') }}" class="{{ $isAuthView && request()->routeIs('login') ? 'active' : '' }}"><i class="bi bi-box-arrow-in-right navicon"></i> Login</a></li>
                <li><a href="{{ route('register') }}" class="{{ $isAuthView && request()->routeIs('register') ? 'active' : '' }}"><i class="bi bi-person-plus navicon"></i> Register</a></li>
            @endauth
        </ul>
    </nav>

</header>

<main class="main flex-grow-1">
{{--    --}}{{-- Top Bar (shows welcome + user info or login/register) --}}
{{--    --}}{{-- Top Bar — same visual style as sidebar --}}
{{--    <nav id="topbar" class="topbar dark-background sticky-top border-0 py-3">--}}
{{--        <div class="container-fluid d-flex align-items-center justify-content-between">--}}

{{--            --}}{{-- Left: burger + brand --}}
{{--            <div class="d-flex align-items-center gap-2">--}}
{{--                <button class="btn btn-ghost-light d-xl-none" id="sidebarToggle" type="button" aria-label="Toggle sidebar">--}}
{{--                    <i class="bi bi-list fs-4"></i>--}}
{{--                </button>--}}

{{--                <a href="{{ url('/') }}" class="brand d-flex align-items-center text-decoration-none">--}}
{{--                    <img src="{{ asset('assets/img/favicon.png') }}" class="me-2" width="22" height="22" alt="">--}}
{{--                    <span class="brand-text fw-semibold text-white">Ahmad Zalloum</span>--}}
{{--                </a>--}}
{{--            </div>--}}

{{--            --}}{{----}}{{-- Center: horizontal nav (same items as sidebar) --}}
{{--            <ul class="topnav list-unstyled d-none d-md-flex align-items-center mb-0">--}}
{{--                <li><a href="/#hero" class="navlink"><i class="bi bi-house navicon"></i><span>Home</span></a></li>--}}
{{--                <li><a href="/#about" class="navlink"><i class="bi bi-person navicon"></i><span>About</span></a></li>--}}
{{--                <li><a href="/#resume" class="navlink"><i class="bi bi-file-earmark-text navicon"></i><span>Resume</span></a></li>--}}
{{--                <li><a href="/#services" class="navlink"><i class="bi bi-hdd-stack navicon"></i><span>Services</span></a></li>--}}
{{--                <li><a href="/#contact" class="navlink"><i class="bi bi-envelope navicon"></i><span>Contact</span></a></li>--}}
{{--            </ul>--}}

{{--            --}}{{-- Right: features + auth --}}
{{--            <div class="d-flex align-items-center gap-2">--}}

{{--                --}}{{-- Features dropdown (تظل كما هي لكن بمظهر داكن) --}}
{{--                <div class="dropdown">--}}
{{--                    <button class="btn btn-ghost-light dropdown-toggle btn-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">--}}
{{--                        <i class="bi bi-grid me-1"></i> Features--}}
{{--                    </button>--}}
{{--                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark shadow">--}}
{{--                        <li class="dropdown-header">Public</li>--}}
{{--                        <li><a class="dropdown-item" href="/#hero"><i class="bi bi-house me-1"></i> Home</a></li>--}}
{{--                        <li><a class="dropdown-item" href="/#about"><i class="bi bi-person me-1"></i> About</a></li>--}}
{{--                        <li><a class="dropdown-item" href="/#resume"><i class="bi bi-file-earmark-text me-1"></i> Resume</a></li>--}}
{{--                        <li><a class="dropdown-item" href="/#services"><i class="bi bi-hdd-stack me-1"></i> Services</a></li>--}}
{{--                        <li><a class="dropdown-item" href="/#contact"><i class="bi bi-envelope me-1"></i> Contact</a></li>--}}
{{--                        <li><hr class="dropdown-divider"></li>--}}
{{--                        <li class="dropdown-header">Posts</li>--}}
{{--                        <li><a class="dropdown-item" href="{{ route('posts.index') }}"><i class="bi bi-card-text me-1"></i> All posts</a></li>--}}
{{--                        @auth--}}
{{--                            <li><a class="dropdown-item" href="{{ route('posts.index', ['mine' => 1]) }}"><i class="bi bi-filter-square me-1"></i> Only mine</a></li>--}}
{{--                            <li><a class="dropdown-item" href="{{ route('posts.create') }}"><i class="bi bi-plus-square me-1"></i> New post</a></li>--}}
{{--                            <li><hr class="dropdown-divider"></li>--}}
{{--                            <li class="dropdown-header">My</li>--}}
{{--                            <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-1"></i> Dashboard</a></li>--}}
{{--                            <li><a class="dropdown-item" href="{{ route('profile.show') }}"><i class="bi bi-person me-1"></i> Profile</a></li>--}}
{{--                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-pencil-square me-1"></i> Edit profile</a></li>--}}

{{--                            @can('viewAny', \App\Models\User::class)--}}
{{--                                <li><hr class="dropdown-divider"></li>--}}
{{--                                <li class="dropdown-header">Admin</li>--}}
{{--                                <li><a class="dropdown-item" href="{{ route('users.index') }}"><i class="bi bi-people me-1"></i> Users</a></li>--}}
{{--                                <li><a class="dropdown-item" href="{{ route('users.archive') }}"><i class="bi bi-archive me-1"></i> Users archive</a></li>--}}
{{--                            @endcan--}}

{{--                            @can('viewAny', \App\Models\DeletionRequest::class)--}}
{{--                                <li><a class="dropdown-item" href="{{ route('deletions.index') }}"><i class="bi bi-hourglass-split me-1"></i> Deletion requests</a></li>--}}
{{--                            @endcan--}}

{{--                            @can('viewAny', \App\Models\ActivityLog::class)--}}
{{--                                <li><a class="dropdown-item" href="{{ route('logs.index') }}"><i class="bi bi-journal-text me-1"></i> Activity logs</a></li>--}}
{{--                            @endcan--}}
{{--                        @endauth--}}
{{--                    </ul>--}}
{{--                </div>--}}

{{--                @auth--}}
{{--                    --}}{{-- avatar + account menu بنفس الطابع الداكن --}}
{{--                    <img--}}
{{--                        src="{{ method_exists(auth()->user(), 'getAvatarUrlAttribute') ? auth()->user()->avatar_url : asset('assets/img/my-profile-img.jpg') }}"--}}
{{--                        alt="avatar" class="rounded-circle object-fit-cover border border-light" width="32" height="32">--}}

{{--                    <div class="dropdown">--}}
{{--                        <button class="btn btn-ghost-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">--}}
{{--                            {{ '@'.auth()->user()->name }}--}}
{{--                        </button>--}}
{{--                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark shadow">--}}
{{--                            <li class="dropdown-item-text small">--}}
{{--                                <div class="fw-semibold">{{ auth()->user()->name }}</div>--}}
{{--                                <div class="text-muted">{{ auth()->user()->email }}</div>--}}
{{--                            </li>--}}
{{--                            <li><hr class="dropdown-divider"></li>--}}
{{--                            <li>--}}
{{--                                <form method="POST" action="{{ route('logout') }}" class="px-3 py-1">--}}
{{--                                    @csrf--}}
{{--                                    <button class="btn btn-danger btn-sm w-100">--}}
{{--                                        <i class="bi bi-box-arrow-right me-1"></i> Logout--}}
{{--                                    </button>--}}
{{--                                </form>--}}
{{--                            </li>--}}
{{--                        </ul>--}}
{{--                    </div>--}}
{{--                @else--}}
{{--                    <a class="btn btn-ghost-light btn-sm" href="{{ route('login') }}">--}}
{{--                        <i class="bi bi-box-arrow-in-right me-1"></i> Login--}}
{{--                    </a>--}}
{{--                    <a class="btn btn-ghost-primary btn-sm" href="{{ route('register') }}">--}}
{{--                        <i class="bi bi-person-plus me-1"></i> Register--}}
{{--                    </a>--}}
{{--                @endauth--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </nav>--}}


    @if (session('success') || session('status') || session('message') || $errors->any())
        <div class="container mt-3">
            @include('partials.alerts')
        </div>
    @endif


    @yield('content')

</main>


<footer id="footer" class="footer position-relative light-background mt-auto">
    <div class="container">
        <div class="copyright text-center">
            <p>© <span>Copyright</span> <strong class="px-1 sitename">Ahmad Zalloum</strong> <span>All Rights Reserved</span></p>
        </div>
    </div>
</footer>

<!-- Scroll Top -->
<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
    <i class="bi bi-arrow-up-short"></i>
</a>

<!-- Preloader -->
<div id="preloader"></div>

<!-- Vendor JS Files -->
<script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/vendor/php-email-form/validate.js') }}"></script>
<script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
<script src="{{ asset('assets/vendor/typed.js/typed.umd.js') }}"></script>
<script src="{{ asset('assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
<script src="{{ asset('assets/vendor/waypoints/noframework.waypoints.js') }}"></script>
<script src="{{ asset('assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
<script src="{{ asset('assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
<script src="{{ asset('assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
<script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>

<!-- Main JS File -->
<script>
    (function(){
        const btn = document.getElementById('sidebarToggle');
        if(btn){
            btn.addEventListener('click', function(){
                // اضغط الزر الأصلي للسايدبار لو موجود
                document.querySelector('.header-toggle')?.click();
            });
        }
    })();
</script>

<script>
    // Auto-dismiss Bootstrap alerts after 4s (pause on hover)
    document.querySelectorAll('.alert').forEach(function (el) {
        let timer = setTimeout(() => {
            try { bootstrap.Alert.getOrCreateInstance(el).close(); } catch (e) {}
        }, 4000);

        el.addEventListener('mouseenter', () => clearTimeout(timer));
    });
</script>

<script src="{{ asset('assets/js/main.js') }}"></script>
@stack('scripts')
</body>
</html>
