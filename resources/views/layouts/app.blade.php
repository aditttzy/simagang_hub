<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') - Admin Siswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fa;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #172554;
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            padding: 25px 15px;
        }

        .sidebar a {
            color: #cbd5e1;
            display: block;
            padding: 12px 15px;
            margin-top: 8px;
            text-decoration: none;
            border-radius: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 25px;
        }

        .navbar-custom {
            background: white;
            padding: 15px 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 15px 8px;
            }

            .sidebar .menu-text,
            .sidebar .brand-text {
                display: none;
            }

            .main-content {
                margin-left: 70px;
                padding: 12px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

@auth
    <div class="sidebar">
        <h4 class="mb-4 brand-text">ADMIN PANEL</h4>

        <a href="{{ route('siswa.index') }}" class="active">
            <i class="bi bi-people"></i>
            <span class="menu-text"> Data Siswa</span>
        </a>

        <hr>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-light w-100">
                <i class="bi bi-box-arrow-right"></i>
                <span class="menu-text"> Logout</span>
            </button>
        </form>
    </div>
@endauth

<div class="@auth main-content @else @endauth">

    @auth
        <div class="navbar-custom d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">@yield('page-title')</h5>
                <small class="text-muted">Sistem Informasi Data Siswa</small>
            </div>

            <div>
                <i class="bi bi-person-circle fs-4"></i>
                <span class="ms-2">{{ Auth::user()->name }}</span>
            </div>
        </div>
    @endauth

    @yield('content')

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.datatables.net/2.2.2/js/dataTables.min.js"></script>

<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
</script>

@stack('scripts')

</body>
</html>
