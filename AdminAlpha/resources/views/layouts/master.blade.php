<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Alpha Computer Accessories - @yield('title', 'Dashboard')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"> 
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="{{ asset('js/auth-check.js') }}"></script>
</head>
<body>
    <!-- Sidebar Navigation -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>Alpha <span>Admin</span></h2>
            <p>Computer Accessories</p>
        </div>
        
        <div class="sidebar-nav">
            <a href="{{ route('dashboard') }}" class="nav-item @if(Request::route()->getName() == 'dashboard') active @endif" data-page="dashboard">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('manage-category') }}" class="nav-item @if(Request::route()->getName() == 'manage-category') active @endif" data-page="manage-category">
                <i class="fas fa-list-alt"></i>
                <span>Manage Category</span>
            </a>
            <a href="{{ route('manage-product') }}" class="nav-item @if(Request::route()->getName() == 'manage-product') active @endif" data-page="manage-product">
                <i class="fas fa-box"></i>
                <span>Manage Product</span>
            </a>
            <a href="{{ route('manage-user') }}" class="nav-item @if(Request::route()->getName() == 'manage-user') active @endif" data-page="manage-user">
                <i class="fas fa-users"></i>
                <span>Manage User</span>
            </a>
            <a href="{{ route('manage-order') }}" class="nav-item @if(Request::route()->getName() == 'manage-order') active @endif" data-page="manage-order">
                <i class="fas fa-shopping-cart"></i>
                <span>Manage Order</span>
            </a>
            <a href="{{ route('view-payment') }}" class="nav-item @if(Request::route()->getName() == 'view-payment') active @endif" data-page="view-payment">
                <i class="fas fa-credit-card"></i>
                <span>View Payment</span>
            </a>
            <a href="{{ route('view-feedback') }}" class="nav-item @if(Request::route()->getName() == 'view-feedback') active @endif" data-page="view-feedback">
                <i class="fas fa-comments"></i>
                <span>View Feedback</span>
            </a>
            <a href="{{ route('manage-delivery') }}" class="nav-item @if(Request::route()->getName() == 'manage-delivery') active @endif" data-page="manage-delivery">
                <i class="fas fa-shipping-fast"></i>
                <span>Manage Delivery</span>
            </a>
             
            <a href="{{ route('manage-profile') }}" class="nav-item @if(Request::route()->getName() == 'manage-profile') active @endif" data-page="profile-settings">
                <i class="fas fa-user-cog"></i>
                <span>Profile Settings</span>
            </a>
        </div>
        
        <div class="sidebar-footer">
            <button class="logout-btn" id="logoutBtn">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </button>
        </div>
    </div>
    
    <!-- Overlay for mobile -->
    <div class="overlay" id="overlay"></div>
    
    <!-- Main Content -->
    <div class="main-content">
        @yield('top-bar')
        
        @yield('content')
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>