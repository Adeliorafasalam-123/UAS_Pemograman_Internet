<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SeminarKu - Tiket Seminar & Workshop')</title>

    <link rel="stylesheet" href="{{ asset('user/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('user/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('user/css/responsive.css') }}">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
        .header_bg {
            background-image: url("{{ asset('user/images/banner-bg.png') }}");
            background-size: cover;
            background-position: center;
            padding: 25px 0;
        }
        .btn-orange { background-color: #f26522; border-color: #f26522; color: #fff; }
        .btn-orange:hover { background-color: #d95416; color: #fff; }
    </style>
</head>
<body>
    @php
        $cartCount = collect(session('cart', []))->sum('qty');
    @endphp

    <div class="header_bg">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                <a href="{{ route('user.home') }}" class="text-white h3 font-weight-bold mb-0">
                    <i class="fa fa-ticket"></i> SeminarKu
                </a>

                <div class="d-flex align-items-center">
                    <a href="{{ route('user.home') }}" class="text-white mr-3">Beranda</a>
                    <a href="{{ route('user.cart.index') }}" class="text-white mr-3">
                        <i class="fa fa-shopping-cart"></i> Keranjang ({{ $cartCount }})
                    </a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.seminar.index') }}" class="btn btn-sm btn-warning mr-3">Panel Admin</a>
                    @endif
                    <span class="text-white mr-3"><i class="fa fa-user"></i> {{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="mb-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger">Logout</button>
                    </form>
                </div>
            </div>

            <form action="{{ route('user.home') }}" method="GET" class="mx-auto" style="max-width: 600px;">
                <div class="input-group">
                    <input type="text" class="form-control" name="keyword" value="{{ request('keyword') }}" placeholder="Cari seminar atau workshop...">
                    <div class="input-group-append">
                        <button class="btn btn-orange" type="submit"><i class="fa fa-search"></i> Cari</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="container py-4">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>

    <div class="copyright_section mt-5">
        <div class="container">
            <p class="copyright_text">&copy; {{ date('Y') }} SeminarKu - Penjualan Tiket Seminar & Workshop</p>
        </div>
    </div>

    <script src="{{ asset('user/js/jquery.min.js') }}"></script>
    <script src="{{ asset('user/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
