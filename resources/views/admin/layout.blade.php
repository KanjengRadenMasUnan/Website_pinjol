<!DOCTYPE html>
<html lang="en" class="h-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel')</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #4361ee;
            --primary-light: #e6ebff;
            --secondary-color: #6c757d;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
            --info-color: #17a2b8;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --border-radius: 12px;
            --shadow-sm: 0 2px 8px rgba(0,0,0,0.06);
            --shadow-md: 0 4px 16px rgba(0,0,0,0.08);
            --shadow-lg: 0 8px 24px rgba(0,0,0,0.12);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: #f8fafc;
            color: #334155;
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }
        
        /* Main Layout Structure */
        .app-wrapper {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }
        
        /* Sidebar */
        .app-sidebar {
            width: 260px;
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            color: white;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease;
            box-shadow: 4px 0 20px rgba(0,0,0,0.1);
        }
        
        .sidebar-header {
            padding: 24px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            text-align: center;
        }
        
        .sidebar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .sidebar-brand:hover {
            color: white;
            opacity: 0.9;
        }
        
        .sidebar-nav {
            padding: 20px 0;
            flex: 1;
            overflow-y: auto;
        }
        
        .nav-item {
            margin-bottom: 4px;
        }
        
        .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            border-left: 3px solid transparent;
            transition: all 0.2s ease;
            position: relative;
        }
        
        .nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left-color: var(--primary-color);
        }
        
        .nav-link.active {
            background: rgba(67, 97, 238, 0.2);
            color: white;
            border-left-color: var(--primary-color);
        }
        
        .nav-link i {
            font-size: 18px;
            width: 24px;
            text-align: center;
        }
        
        .nav-badge {
            margin-left: auto;
            font-size: 0.75rem;
            padding: 2px 8px;
            min-width: 20px;
        }
        
        /* Main Content Area */
        .app-main {
            flex: 1;
            margin-left: 260px;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }
        
        /* Top Navigation Bar */
        .app-navbar {
            background: white;
            padding: 0 30px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: var(--shadow-sm);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .navbar-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .sidebar-toggle {
            background: none;
            border: none;
            color: var(--secondary-color);
            font-size: 20px;
            cursor: pointer;
            padding: 8px;
            border-radius: 8px;
            transition: all 0.2s;
            display: none;
        }
        
        .sidebar-toggle:hover {
            background: var(--primary-light);
            color: var(--primary-color);
        }
        
        .page-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1e293b;
            margin: 0;
        }
        
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .user-dropdown {
            position: relative;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .user-avatar:hover {
            transform: scale(1.05);
        }
        
        .dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            background: white;
            border-radius: 8px;
            box-shadow: var(--shadow-lg);
            border: 1px solid #e2e8f0;
            min-width: 200px;
            z-index: 1000;
            margin-top: 10px;
            animation: slideDown 0.2s ease;
        }
        
        .dropdown-menu.show {
            display: block;
        }
        
        .dropdown-item {
            padding: 10px 16px;
            color: #334155;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: background-color 0.2s;
        }
        
        .dropdown-item:hover {
            background-color: #f8fafc;
            color: var(--primary-color);
        }
        
        .dropdown-divider {
            height: 1px;
            background-color: #e2e8f0;
            margin: 8px 0;
        }
        
        /* Content Container */
        .content-container {
            flex: 1;
            padding: 30px;
            background: #f8fafc;
            min-height: calc(100vh - 70px);
        }
        
        .content-wrapper {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        /* Centered Layout Utilities */
        .centered-layout {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .section-centered {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .card-centered {
            margin-left: auto;
            margin-right: auto;
            text-align: center;
        }
        
        /* Card Styles */
        .card {
            background: white;
            border-radius: var(--border-radius);
            border: 1px solid #e2e8f0;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
        }
        
        .card:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }
        
        .card-header {
            padding: 20px 24px;
            border-bottom: 1px solid #e2e8f0;
            background: white;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
        }
        
        .card-body {
            padding: 24px;
        }
        
        /* Sidebar Footer */
        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            text-align: center;
        }
        
        .user-info {
            padding: 10px 0;
        }
        
        .user-avatar.small {
            width: 40px;
            height: 40px;
            margin: 0 auto 10px;
        }
        
        /* Animations */
        @keyframes fadeIn {
            from { 
                opacity: 0; 
                transform: translateY(10px); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0); 
            }
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-fade {
            animation: fadeIn 0.4s ease;
        }
        
        /* Responsive Design */
        @media (max-width: 992px) {
            .app-sidebar {
                transform: translateX(-100%);
            }
            
            .app-sidebar.active {
                transform: translateX(0);
            }
            
            .app-main {
                margin-left: 0;
            }
            
            .sidebar-toggle {
                display: block;
            }
            
            .content-container {
                padding: 20px;
            }
            
            .app-navbar {
                padding: 0 20px;
            }
        }
        
        @media (max-width: 768px) {
            .app-navbar {
                height: 60px;
                padding: 0 15px;
            }
            
            .page-title {
                font-size: 1.25rem;
            }
            
            .content-container {
                padding: 15px;
            }
            
            .sidebar-brand span {
                display: none;
            }
            
            .sidebar-header {
                padding: 20px 15px;
            }
        }
        
        @media (max-width: 576px) {
            .content-container {
                padding: 10px;
            }
            
            .page-title {
                font-size: 1.1rem;
            }
        }
        
        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
        
        /* Custom utilities */
        .badge {
            font-size: 0.75em;
            font-weight: 600;
            padding: 4px 8px;
        }
        
        .ms-auto {
            margin-left: auto;
        }
        
        .text-danger {
            color: var(--danger-color) !important;
        }
        
        .text-muted {
            color: #64748b !important;
        }
        
        .small {
            font-size: 0.875rem;
        }
        
        .mb-0 {
            margin-bottom: 0 !important;
        }
        
        .mb-2 {
            margin-bottom: 0.5rem !important;
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <div class="app-wrapper">
        <!-- Sidebar -->
        <aside class="app-sidebar" id="sidebar">
            <div class="sidebar-header">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
                    <i class="bi bi-shield-check"></i>
                    <span>AdminPanel</span>
                </a>
            </div>
            
            <nav class="sidebar-nav">
                <div class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ Request::routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
    </div>
                
                <div class="nav-item">
                    <a href="{{ route('admin.kyc.index') }}" class="nav-link {{ Request::routeIs('admin.kyc.*') ? 'active' : '' }}">
                        <i class="bi bi-person-badge"></i>
                        <span>KYC Verification</span>
                        @if(($kycPendingCount ?? 0) > 0)
                            <span class="badge bg-danger nav-badge">{{ $kycPendingCount }}</span>
                        @endif
                    </a>
                </div>
                
                <div class="nav-item">
                    <a href="{{ route('admin.loans.index') }}" class="nav-link {{ Request::routeIs('admin.loans.*') ? 'active' : '' }}">
                        <i class="bi bi-cash-coin"></i>
                        <span>Loan Management</span>
                        @if(($loansPendingCount ?? 0) > 0)
                            <span class="badge bg-warning nav-badge">{{ $loansPendingCount }}</span>
                        @endif
                    </a>
                </div>
                
                <div class="nav-item">
                    <a href="{{ route('admin.reports.index') }}" class="nav-link {{ Request::routeIs('admin.reports.*') ? 'active' : '' }}">
                        <i class="bi bi-graph-up"></i>
                        <span>Reports</span>
                    </a>
                </div>
            </nav>
            
            <div class="sidebar-footer">
                <div class="user-info">
                    <div class="user-avatar small">
                        {{ strtoupper(substr(Auth::guard('admin')->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <p class="mb-0 small">{{ Auth::guard('admin')->user()->name ?? 'Admin' }}</p>
                    <p class="mb-0 text-muted small">{{ Auth::guard('admin')->user()->email ?? 'admin@example.com' }}</p>
                </div>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="app-main">
            <!-- Top Navigation -->
            <header class="app-navbar">
                <div class="navbar-left">
                    <button class="sidebar-toggle" id="sidebarToggle">
                        <i class="bi bi-list"></i>
                    </button>
                    <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
                </div>
                
                <div class="navbar-right">
                    <div class="user-dropdown">
                        <div class="user-avatar" id="userMenuToggle">
                            {{ strtoupper(substr(Auth::guard('admin')->user()->name ?? 'A', 0, 1)) }}
                        </div>
                        <div class="dropdown-menu" id="userMenu">
                            <a class="dropdown-item" href="#">
                                <i class="bi bi-person me-2"></i> Profile
                            </a>
                            <a class="dropdown-item" href="#">
                                <i class="bi bi-gear me-2"></i> Settings
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-danger" href="{{ route('admin.logout') }}">
                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                            </a>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Content Area -->
            <div class="content-container">
                <div class="content-wrapper">
                    @yield('content')
                </div>
            </div>
        </main>
    </div>
    
    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Toggle Sidebar
        document.getElementById('sidebarToggle').addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            document.getElementById('sidebar').classList.toggle('active');
        });
        
        // Toggle User Menu
        const userMenuToggle = document.getElementById('userMenuToggle');
        const userMenu = document.getElementById('userMenu');
        
        userMenuToggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            userMenu.classList.toggle('show');
        });
        
        // Close menus when clicking outside
        document.addEventListener('click', function(e) {
            // Close user menu
            if (userMenu && !userMenu.contains(e.target) && e.target !== userMenuToggle) {
                userMenu.classList.remove('show');
            }
            
            // Close sidebar on mobile when clicking outside
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebarToggle');
            
            if (window.innerWidth <= 992 && 
                sidebar && 
                sidebar.classList.contains('active') &&
                !sidebar.contains(e.target) && 
                e.target !== sidebarToggle &&
                !sidebarToggle.contains(e.target)) {
                sidebar.classList.remove('active');
            }
        });
        
        // Update active nav based on current URL
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.nav-link');
            
            navLinks.forEach(link => {
                const href = link.getAttribute('href');
                if (href && currentPath.startsWith(href.replace(/\/+$/, ''))) {
                    link.classList.add('active');
                }
            });
        });
        
        // Add fade animation to new content
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.type === 'childList') {
                    mutation.addedNodes.forEach(function(node) {
                        if (node.nodeType === 1 && node.classList) {
                            node.classList.add('animate-fade');
                        }
                    });
                }
            });
        });
        
        const contentWrapper = document.querySelector('.content-wrapper');
        if (contentWrapper) {
            observer.observe(contentWrapper, {
                childList: true,
                subtree: true
            });
        }
        
        // Handle window resize
        window.addEventListener('resize', function() {
            const sidebar = document.getElementById('sidebar');
            if (window.innerWidth > 992 && sidebar) {
                sidebar.classList.remove('active');
            }
        });
        
        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>