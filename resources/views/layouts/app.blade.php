<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SILAKBAN')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon-32x32.png') }}">
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #2c5aa0;
            --secondary-color: #1e3d72;
            --sidebar-width: 280px;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        
        /* Header */
        .top-header {
            background: white;
            color: #495057;
            padding: 12px 20px;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1020;
            border-bottom: 1px solid #e9ecef;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .hamburger-btn {
            background: none;
            border: none;
            color: #495057;
            font-size: 20px;
            cursor: pointer;
            padding: 8px;
            border-radius: 8px;
            transition: background-color 0.3s;
        }
        
        .hamburger-btn:hover {
            background-color: #f8f9fa;
        }
        
        .app-title {
            font-size: 24px;
            font-weight: bold;
            margin: 0;
            color: #495057;
        }
        
        .profile-dropdown {
            position: relative;
        }
        
        .profile-btn {
            background: none;
            border: none;
            padding: 0;
            cursor: pointer;
        }
        
        .profile-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid #e9ecef;
            transition: border-color 0.3s;
        }
        
        .profile-img:hover {
            border-color: #495057;
        }
        
        .dropdown-menu {
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            border: none;
            margin-top: 8px;
        }
        
        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: -var(--sidebar-width);
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(135deg, #2c5aa0, #1e3d72 100%);;
            border-right: 1px solid rgba(255,255,255,0.2);
            transition: left 0.3s ease;
            z-index: 1030;
            overflow-y: auto;
        }
        
        .sidebar.open {
            left: 0;
        }
        
        .sidebar-header {
            padding: 12px 20px;
            border-bottom: 1px solid rgb(64, 112, 185);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .sidebar-logo img {
            width: 40px;
            height: 40px;
        }
        
        .sidebar-title {
            font-weight: bold;
            color: white;
            margin: 0;
        }
        
        .sidebar-close {
            background: none;
            border: none;
            font-size: 20px;
            color: white;
            cursor: pointer;
            padding: 4px;
            border-radius: 4px;
        }
        
        .sidebar-close:hover {
            background-color:rgb(99, 149, 199);
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }
        
        .sidebar-menu li {
            margin-bottom: 4px;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            color: rgba(255,255,255,0.9);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .sidebar-menu a:hover {
            background-color: #f8f9fa;
            color: var(--primary-color);
        }
        
        .sidebar-menu a.active {
            background-color:rgb(64, 112, 185);
            color: white;
            border-right: 4px solid var(--secondary-color);
        }
        
        .sidebar-menu i {
            width: 20px;
            text-align: center;
        }
        
        /* Overlay */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            background-color: rgba(0,0,0,0.5);
            z-index: 1025;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        
        .sidebar-overlay.show {
            opacity: 1;
            visibility: visible;
        }
        
        /* Main Content */
        .main-content {
            margin-top: 60px;
            padding: 20px;
            min-height: calc(100vh - 60px);
        }
        
        /* Footer */
        .main-footer {
            /* background-color: white; */
            padding: 20px;
            text-align: center;
            border-top: 1px solid #e9ecef;
            margin-top: 100px;
            color: #6c757d;
        }
        
        /* Desktop Styles */
        @media (min-width: 992px) {
            .app-title {
                visibility: hidden;
            }

            .sidebar {
                left: 0;
                width: 20%;
                min-width: 250px;
                max-width: 300px;
            }
            
            .sidebar-close {
                display: none;
            }
            
            .main-content {
                margin-left: 20%;
                min-width: 250px;
                max-width: calc(100% - 300px);
            }
            
            .sidebar-overlay {
                display: none;
            }
        }

        @media (max-width: 991.98px) {
            .sidebar {
                left: -100%; /* Pastikan sidebar tersembunyi di mobile */
            }
            
            .sidebar.open {
                left: 0;
            }
            
            .sidebar-header {
                padding-top: 20px; /* Padding normal untuk mobile */
            }
        }
        
        /* Mobile adjustments */
        @media (max-width: 576px) {
            .app-title {
                font-size: 20px;
            }
            
            .main-content {
                padding: 15px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Header -->
    @include('layouts.partials.header')
    
    <!-- Sidebar -->
    @include('layouts.partials.sidebar')
    
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    
    <!-- Main Content -->
    <div class="main-content">
        @yield('content')
        
        <!-- Footer -->
        @include('layouts.partials.footer')
    </div>
    
    
    <script>
        // Sidebar functionality
        const hamburgerBtn = document.getElementById('hamburgerBtn');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const sidebarClose = document.getElementById('sidebarClose');
        
        function toggleSidebar() {
            sidebar.classList.toggle('open');
            sidebarOverlay.classList.toggle('show');
        }
        
        hamburgerBtn.addEventListener('click', toggleSidebar);
        sidebarClose.addEventListener('click', toggleSidebar);
        sidebarOverlay.addEventListener('click', toggleSidebar);
        
        // Auto-close sidebar on desktop
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 992) {
                sidebar.classList.remove('open');
                sidebarOverlay.classList.remove('show');
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            const dateInputs = document.querySelectorAll('input[type="date"]');

            dateInputs.forEach(input => {
                input.addEventListener('focus', function () {
                    // Jika showPicker tersedia, panggil agar langsung muncul
                    this.showPicker?.();
                });

                // Tambahan UX: ubah cursor agar lebih interaktif
                input.style.cursor = 'pointer';
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>