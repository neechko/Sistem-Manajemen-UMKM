<?php
// Include functions jika belum di-include oleh file pemanggil
if (!function_exists('getFlash')) {
    include '../config/Functions.php';
}
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title . ' - Sistem Manajemen UMKM' : 'Sistem Manajemen UMKM'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --success-color: #27ae60;
            --danger-color: #e74c3c;
            --warning-color: #f39c12;
        }

        body {
            background-color: #ecf0f1;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background-color: var(--primary-color) !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            font-weight: bold;
            font-size: 1.3rem;
        }

        .sidebar {
            background-color: white;
            border-right: 1px solid #dee2e6;
            min-height: calc(100vh - 60px);
            padding: 20px 0;
        }

        .sidebar-toggle {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            padding: 0.5rem;
        }

        .sidebar-toggle i {
            font-size: 1.5rem;
        }

        .nav-link {
            color: #333 !important;
            padding: 12px 20px !important;
            border-left: 4px solid transparent;
            transition: all 0.3s;
        }

        .nav-link:hover {
            background-color: #f8f9fa;
            border-left-color: var(--secondary-color);
            color: var(--secondary-color) !important;
        }

        .nav-link.active {
            background-color: #e3f2fd;
            border-left-color: var(--secondary-color);
            color: var(--secondary-color) !important;
            font-weight: 500;
        }

        .content-area {
            padding: 30px;
        }

        .card {
            border: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .card-header {
            background-color: var(--primary-color);
            color: white;
            border-radius: 8px 8px 0 0 !important;
        }

        .btn-primary {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }

        .btn-primary:hover {
            background-color: #2980b9;
            border-color: #2980b9;
        }

        .btn-success {
            background-color: var(--success-color);
            border-color: var(--success-color);
        }

        .btn-danger {
            background-color: var(--danger-color);
            border-color: var(--danger-color);
        }

        .btn-warning {
            background-color: var(--warning-color);
            border-color: var(--warning-color);
            color: white;
        }

        .alert {
            border-radius: 8px;
        }

        .form-label {
            font-weight: 500;
            color: #333;
        }

        .form-control, .form-select {
            border-radius: 6px;
            border: 1px solid #ddd;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }

        table {
            background-color: white;
        }

        table thead {
            background-color: #f8f9fa;
        }

        .table-striped > tbody > tr:nth-of-type(odd) {
            background-color: #f8f9fa;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 500;
        }

        .stat-card {
            border-radius: 8px;
            padding: 20px;
            color: white;
            text-align: center;
            margin-bottom: 20px;
        }

        .stat-card h5 {
            margin-bottom: 10px;
            font-weight: 600;
        }

        .stat-card p {
            font-size: 2rem;
            font-weight: bold;
            margin: 0;
        }

        .bg-info-custom {
            background: linear-gradient(135deg, var(--secondary-color), #2980b9);
        }

        .bg-success-custom {
            background: linear-gradient(135deg, var(--success-color), #229954);
        }

        .bg-danger-custom {
            background: linear-gradient(135deg, var(--danger-color), #c0392b);
        }

        .bg-warning-custom {
            background: linear-gradient(135deg, var(--warning-color), #e67e22);
        }

        .footer {
            background-color: var(--primary-color);
            color: white;
            text-align: center;
            padding: 15px;
            margin-top: 30px;
        }

        .is-invalid {
            border-color: var(--danger-color) !important;
        }

        .error-message {
            color: var(--danger-color);
            font-size: 0.875rem;
            margin-top: 5px;
        }

        /* Mobile Responsive Styles */
        @media (max-width: 991px) {
            .navbar-brand {
                font-size: 1.1rem;
            }

            .sidebar-toggle {
                display: block;
            }

            .sidebar {
                min-height: auto;
                padding: 10px 0;
                margin-bottom: 20px;
                border-right: none;
                border-bottom: 1px solid #dee2e6;
            }

            .nav-link {
                padding: 10px 15px !important;
                font-size: 0.95rem;
            }

            .content-area {
                padding: 15px;
            }

            .card-header {
                padding: 10px 15px;
            }

            .card-body {
                padding: 15px;
            }

            table {
                font-size: 0.85rem;
            }

            .stat-card p {
                font-size: 1.5rem;
            }

            .form-label {
                font-size: 0.9rem;
            }

            .btn {
                padding: 6px 12px;
                font-size: 0.85rem;
            }
        }

        @media (max-width: 768px) {
            body {
                font-size: 14px;
            }

            .navbar {
                padding: 0.5rem 0;
            }

            .navbar-brand {
                font-size: 1rem;
            }

            .navbar-brand i {
                margin-right: 5px;
            }

            .container-fluid {
                padding-left: 10px;
                padding-right: 10px;
            }

            .row {
                margin-left: -10px;
                margin-right: -10px;
            }

            .sidebar {
                display: none;
                position: fixed;
                left: 0;
                top: 60px;
                width: 250px;
                height: calc(100vh - 60px);
                z-index: 1000;
                box-shadow: 2px 0 5px rgba(0,0,0,0.1);
            }

            .sidebar.show {
                display: block;
            }

            .col-md-2 {
                width: 100%;
                max-width: 100%;
                flex: 0 0 100%;
                padding: 10px;
            }

            .col-md-10 {
                width: 100%;
                max-width: 100%;
                flex: 0 0 100%;
                padding: 10px;
            }

            .sidebar-toggle {
                display: block;
                margin-right: 15px;
            }

            body.sidebar-open {
                overflow: hidden;
            }

            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0,0,0,0.5);
                z-index: 999;
            }

            .sidebar-overlay.show {
                display: block;
            }

            .content-area {
                padding: 10px;
            }

            .stat-card {
                margin-bottom: 15px;
                padding: 15px;
            }

            .stat-card h5 {
                font-size: 0.9rem;
                margin-bottom: 8px;
            }

            .stat-card p {
                font-size: 1.3rem;
            }

            table {
                font-size: 0.75rem;
            }

            table th, table td {
                padding: 8px 5px;
            }

            .btn-sm {
                padding: 4px 8px;
                font-size: 0.7rem;
            }

            .form-control,
            .form-select {
                font-size: 14px;
                padding: 8px 10px;
            }

            .card {
                margin-bottom: 15px;
            }

            .card-header {
                padding: 10px 12px;
            }

            .card-header h5 {
                font-size: 1rem;
                margin-bottom: 0;
            }

            .card-body {
                padding: 12px;
            }

            .form-label {
                font-size: 0.85rem;
                margin-bottom: 5px;
            }

            .error-message {
                font-size: 0.75rem;
                margin-top: 3px;
            }

            .nav-link {
                padding: 8px 10px !important;
                font-size: 0.85rem;
            }

            .alert {
                padding: 12px 15px;
                margin-bottom: 15px;
            }

            .alert h5 {
                font-size: 0.9rem;
                margin-bottom: 8px;
            }

            .alert ul {
                margin-bottom: 0;
                padding-left: 20px;
            }

            .alert li {
                font-size: 0.8rem;
            }

            .tab-content {
                padding: 0;
            }

            .nav-tabs {
                margin-bottom: 15px;
            }

            .nav-tabs .nav-link {
                padding: 8px 10px;
                font-size: 0.8rem;
            }

            .badge {
                padding: 4px 8px;
                font-size: 0.7rem;
            }

            .footer {
                padding: 10px 15px;
                font-size: 0.8rem;
                margin-top: 20px;
            }

            .footer p {
                margin: 0;
            }

            .row .col-md-3,
            .row .col-md-6,
            .row .col-md-12 {
                padding: 10px;
            }

            h2 {
                font-size: 1.3rem;
                margin-bottom: 15px;
            }

            h5 {
                font-size: 1rem;
            }

            .navbar-toggler {
                padding: 0.25rem 0.5rem;
            }

            .navbar-toggler-icon {
                width: 1.25rem;
                height: 1.25rem;
            }
        }

        @media (max-width: 576px) {
            body {
                font-size: 13px;
            }

            .navbar-brand {
                font-size: 0.9rem;
            }

            .container-fluid {
                padding-left: 5px;
                padding-right: 5px;
            }

            .content-area {
                padding: 8px;
            }

            .stat-card {
                padding: 12px;
                margin-bottom: 10px;
            }

            .stat-card h5 {
                font-size: 0.8rem;
            }

            .stat-card p {
                font-size: 1.1rem;
            }

            table {
                font-size: 0.65rem;
            }

            table th {
                padding: 5px 3px !important;
            }

            table td {
                padding: 5px 3px !important;
            }

            .btn-sm {
                padding: 3px 6px;
                font-size: 0.65rem;
            }

            .form-control,
            .form-select {
                font-size: 13px;
                padding: 6px 8px;
                height: auto;
            }

            .form-label {
                font-size: 0.8rem;
                margin-bottom: 3px;
            }

            .card-body {
                padding: 10px;
            }

            .card-header {
                padding: 8px 10px;
            }

            .card-header h5 {
                font-size: 0.9rem;
            }

            .btn {
                padding: 5px 10px;
                font-size: 0.75rem;
                margin: 2px;
            }

            .alert {
                padding: 10px 12px;
                margin-bottom: 10px;
            }

            .alert h5 {
                font-size: 0.85rem;
            }

            .alert ul {
                padding-left: 18px;
            }

            .alert li {
                font-size: 0.75rem;
                margin-bottom: 3px;
            }

            h2 {
                font-size: 1.1rem;
                margin-bottom: 10px;
            }

            h5 {
                font-size: 0.9rem;
            }

            .nav-tabs .nav-link {
                padding: 6px 8px;
                font-size: 0.7rem;
                white-space: nowrap;
            }

            .nav-tabs {
                margin-bottom: 10px;
            }

            .badge {
                padding: 3px 6px;
                font-size: 0.6rem;
            }

            .footer {
                padding: 8px 10px;
                font-size: 0.75rem;
            }

            .row {
                margin-left: -5px;
                margin-right: -5px;
            }

            .col-md-3,
            .col-md-6,
            .col-md-12 {
                padding: 5px;
            }

            textarea.form-control {
                min-height: 80px;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid text-center">
            <button class="sidebar-toggle" id="sidebarToggle" type="button">
                <i class="bi bi-list"></i>
            </button>
            <a class="navbar-brand text-center" href="../pages/dashboard.php">
                <i class="bi bi-building"></i> Sistem Manajemen UMKM
            </a>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-2 sidebar">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>" href="dashboard.php">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'umkm.php') ? 'active' : ''; ?>" href="umkm.php">
                            <i class="bi bi-shop"></i> Data UMKM
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'produk.php') ? 'active' : ''; ?>" href="produk.php">
                            <i class="bi bi-box"></i> Data Produk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'penjualan.php') ? 'active' : ''; ?>" href="penjualan.php">
                            <i class="bi bi-cash-coin"></i> Data Penjualan
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Main Content -->
            <main class="col-md-10 content-area">
                <?php
                $flash = getFlash();
                if ($flash):
                ?>
                <div class="alert alert-<?php echo $flash['type'] == 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                    <i class="bi bi-<?php echo $flash['type'] == 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                    <?php echo $flash['message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const navLinks = document.querySelectorAll('.sidebar .nav-link');

            // Toggle sidebar
            sidebarToggle.addEventListener('click', function(e) {
                e.preventDefault();
                sidebar.classList.toggle('show');
                overlay.classList.toggle('show');
                document.body.style.overflow = sidebar.classList.contains('show') ? 'hidden' : 'auto';
            });

            // Close sidebar when clicking on link
            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    sidebar.classList.remove('show');
                    overlay.classList.remove('show');
                    document.body.style.overflow = 'auto';
                });
            });

            // Close sidebar when clicking on overlay
            overlay.addEventListener('click', function() {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
                document.body.style.overflow = 'auto';
            });

            // Close sidebar on window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth > 991) {
                    sidebar.classList.remove('show');
                    overlay.classList.remove('show');
                    document.body.style.overflow = 'auto';
                }
            });
        });
    </script>

