<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Badminton Club')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Font Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @stack('styles')

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f4f6f9;
            color: #333;
            overflow-x: hidden;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 260px;
            background: #ffffff;
            padding: 20px 0;
            z-index: 1050;
            transition: transform 0.3s ease;
            overflow-y: auto;
            border-right: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.03);
        }

        .sidebar .brand {
            text-align: center;
            padding: 0 20px 30px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .sidebar .brand h3 {
            font-weight: 700;
            font-size: 1.5rem;
            color: #00b894;
            letter-spacing: 1px;
        }

        .sidebar .brand h3 i {
            color: #00b894;
        }

        .sidebar .brand small {
            color: #888;
            font-size: 0.75rem;
            display: block;
            margin-top: -5px;
        }

        .sidebar .mode-label {
            text-align: center;
            font-size: 0.8rem;
            color: #888;
            padding: 10px 0 5px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            margin-bottom: 10px;
        }
        .sidebar .mode-label span {
            background: #f0f0f0;
            padding: 4px 12px;
            border-radius: 20px;
            color: #555;
            font-weight: 500;
        }

        .sidebar .nav {
            flex-direction: column;
            padding: 10px 15px;
        }

        .sidebar .nav-item {
            margin-bottom: 2px;
        }

        .sidebar .nav-link {
            color: #555;
            padding: 10px 20px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 14px;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.3s;
            text-decoration: none;
        }

        .sidebar .nav-link i {
            width: 22px;
            font-size: 1.1rem;
            text-align: center;
            color: #888;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(0, 184, 148, 0.08);
            color: #00b894;
            box-shadow: inset 3px 0 0 #00b894;
        }

        .sidebar .nav-link.active {
            background: rgba(0, 184, 148, 0.12);
            color: #00b894;
        }

        .sidebar .nav-link:hover i,
        .sidebar .nav-link.active i {
            color: #00b894;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
            background: #f4f6f9;
            transition: margin-left 0.3s;
        }

        /* ===== TOP NAVBAR ===== */
        .top-navbar {
            background: #ffffff;
            padding: 12px 30px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1040;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
        }

        .top-navbar .navbar-brand {
            color: #333;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .top-navbar .navbar-brand i {
            color: #00b894;
            font-size: 1.5rem;
        }

        .top-navbar .nav-link {
            color: #555 !important;
            transition: color 0.3s;
        }
        .top-navbar .nav-link:hover {
            color: #00b894 !important;
        }

        .top-navbar .dropdown-menu {
            background: #ffffff;
            border: 1px solid rgba(0,0,0,0.05);
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.06);
        }
        .top-navbar .dropdown-item {
            color: #333;
        }
        .top-navbar .dropdown-item:hover {
            background: rgba(0,184,148,0.06);
            color: #00b894;
        }
        .top-navbar .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, #00b894, #00cec9);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 600;
        }

        .sidebar-toggle {
            background: transparent;
            border: none;
            color: #555;
            font-size: 1.5rem;
            cursor: pointer;
            display: none;
        }

        /* ===== CARDS ===== */
        .card {
            background: #ffffff;
            border: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            transition: transform 0.2s, box-shadow 0.2s;
            color: #333;
        }
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
        }
        .card .card-header {
            background: transparent;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            font-weight: 600;
            padding: 18px 24px;
            color: #333;
        }
        .card .card-body {
            padding: 24px;
        }

        .stat-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 24px;
            border: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        }
        .stat-card .icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            background: rgba(0, 184, 148, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: #00b894;
        }
        .stat-card .info h5 {
            font-size: 0.9rem;
            font-weight: 400;
            color: #888;
            margin-bottom: 2px;
        }
        .stat-card .info h2 {
            font-weight: 700;
            color: #333;
            margin: 0;
            font-size: 2.2rem;
        }
        .stat-card .info small {
            color: #999;
            font-size: 0.8rem;
        }

        /* ===== TABLES ===== */
        .table {
            color: #333;
            border-color: rgba(0, 0, 0, 0.05);
        }
        .table thead th {
            border-bottom: 2px solid rgba(0,0,0,0.05);
            font-weight: 600;
            color: #666;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }
        .table tbody td {
            border-bottom: 1px solid rgba(0,0,0,0.05);
            color: #333;
        }
        .table tbody tr:hover {
            background: rgba(0,184,148,0.02);
        }
        .badge-status {
            padding: 6px 14px;
            border-radius: 50px;
            font-weight: 500;
            font-size: 0.75rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #00b894, #00cec9);
            border: none;
            color: #fff;
            border-radius: 50px;
            padding: 10px 24px;
            font-weight: 500;
        }
        .btn-primary:hover {
            transform: scale(1.02);
            box-shadow: 0 8px 25px rgba(0,184,148,0.3);
            color: #fff;
        }
        .btn-outline-secondary {
            border-color: rgba(0,0,0,0.1);
            color: #555;
        }
        .btn-outline-secondary:hover {
            background: rgba(0,0,0,0.03);
            color: #333;
        }

        .form-control, .form-select {
            background: #f8f9fa;
            border: 1px solid rgba(0,0,0,0.08);
            border-radius: 12px;
            padding: 12px 16px;
            color: #333;
        }
        .form-control:focus, .form-select:focus {
            background: #f8f9fa;
            border-color: #00b894;
            box-shadow: 0 0 0 3px rgba(0,184,148,0.12);
        }
        .form-label {
            font-weight: 500;
            color: #555;
            font-size: 0.9rem;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
            .sidebar-toggle {
                display: block;
            }
        }
        @media (max-width: 767.98px) {
            .top-navbar {
                padding: 12px 16px;
            }
            .stat-card {
                flex-direction: column;
                text-align: center;
            }
        }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f4f6f9; }
        ::-webkit-scrollbar-thumb { background: #00b894; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #00cec9; }
        .text-gradient {
            background: linear-gradient(135deg, #00b894, #00cec9);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        @include('layouts.sidebar')
        <div class="main-content">
            @include('layouts.navbar')
            <div class="container-fluid px-4 py-4">
                @yield('content')
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>