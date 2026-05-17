<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titxle', 'Admin Dashboard')</title>
    <!-- Bootstrap & Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-size: 14px;
            background: #f7f8fa;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #ffffff;
        }

        .sidebar .nav-link {
            color: #333;
            border-radius: 6px;
            margin-bottom: 4px;
        }

        .sidebar .nav-link.active {
            background: #0d6efd;
            color: white !important;
        }

        .sidebar .nav-link:hover {
            background: #e7f1ff;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
            }
        }
    </style>
</head>

<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <nav class="sidebar border-end p-3">
            <h5 class="mb-4"><i class="bi bi-person-workspace"></i> Admin
                Panel</h5>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('kategori.index') }}" class="nav-link {{request()->routeIs('kategori.*') ? 'active' : '' }}">
                        <i class="bi bi-tags"></i> Kategori
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('produk.index') }}" class="nav-link {{request()->routeIs('produk.*') ? 'active' : '' }}">
                        <i class="bi bi-box-seam"></i> Produk
                    </a>
                </li>
            </ul>
        </nav>
        <!-- Content -->
        <div class="flex-grow-1 p-4">
            <header class="mb-4 border-bottom pb-2">
                <h4>@yield('header', 'Dashboard')</h4>
            </header>
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show"
                role="alert">
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

            </div>
            @endif
            @yield('content')
        </div>
    </div>
    <!-- Bootstrap Script -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>