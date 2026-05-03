@extends('layouts.master')

@section('title', 'Dashboard')

@section('top-bar')
<div class="top-bar">
    <div class="menu-toggle" id="menuToggle">
        <i class="fas fa-bars"></i>
    </div>
    
    <div class="page-title">
        <h1>Dashboard</h1>
        <p>Welcome back, Admin! Here's what's happening today.</p>
    </div>
    
    <div class="user-info">
        <div class="user-avatar">A</div>
        <div>
            <h4>Admin User</h4>
            <p>Super Administrator</p>
        </div>
    </div>
</div>
@endsection

@section('content')
<div id="dashboard" class="page active-page">
    <div class="dashboard-cards">
        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-value">{{ $totalCategories }}</div>
                    <div class="card-label">Categories</div>
                </div>
                <div class="card-icon category">
                    <i class="fas fa-list-alt"></i>
                </div>
            </div>
            <div class="card-change positive">
                <i class="fas fa-arrow-up"></i>
                <span>{{ $newCategories }} new this month</span>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-value">{{ $totalProducts }}</div>
                    <div class="card-label">Products</div>
                </div>
                <div class="card-icon product">
                    <i class="fas fa-box"></i>
                </div>
            </div>
            <div class="card-change positive">
                <i class="fas fa-arrow-up"></i>
                <span>{{ $newProducts }} new this month</span>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-value">{{ $totalUsers }}</div>
                    <div class="card-label">Users</div>
                </div>
                <div class="card-icon user">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <div class="card-change positive">
                <i class="fas fa-arrow-up"></i>
                <span>{{ $newUsers }} new this month</span>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-value">{{ $totalOrders }}</div>
                    <div class="card-label">Orders</div>
                </div>
                <div class="card-icon order">
                    <i class="fas fa-shopping-cart"></i>
                </div>
            </div>
            <div class="card-change positive">
                <i class="fas fa-arrow-up"></i>
                <span>{{ $newOrdersToday }} new today</span>
            </div>
        </div>
    </div>
    
  <div class="recent-activity">
    <h3 class="section-title">
        <i class="fas fa-history"></i>
        <span>Recent Activity</span>
    </h3>
    
    <ul class="activity-list">

        @forelse($activities as $activity)
        <li class="activity-item">

            <div class="activity-icon 
                @if($activity->type == 'add') add
                @elseif($activity->type == 'update') update
                @else remove
                @endif
            ">
                <i class="
                    @if($activity->type == 'add') fas fa-plus
                    @elseif($activity->type == 'update') fas fa-edit
                    @else fas fa-trash
                    @endif
                "></i>
            </div>

            <div class="activity-details">
                <h4>{{ $activity->title }}</h4>
                <p>{{ $activity->description }}</p>
            </div>

            <div class="activity-time">
                {{ $activity->created_at->diffForHumans() }}
            </div>

        </li>
        @empty
        <li class="activity-item">
            <div class="activity-details">
                <h4>No Recent Activity</h4>
                <p>No activity found.</p>
            </div>
        </li>
        @endforelse

    </ul>
</div>

    
    <div class="quick-actions">
        <a href="{{ route('manage-category') }}" class="action-btn" data-page="manage-category">
            <i class="fas fa-list-alt"></i>
            <span>Manage Category</span>
        </a>
        
        <a href="{{ route('manage-product') }}" class="action-btn" data-page="manage-product">
            <i class="fas fa-box"></i>
            <span>Manage Product</span>
        </a>
        
        <a href="{{ route('manage-user') }}" class="action-btn" data-page="manage-user">
            <i class="fas fa-users"></i>
            <span>Manage User</span>
        </a>
        
        <a href="{{ route('manage-order') }}" class="action-btn" data-page="manage-order">
            <i class="fas fa-shopping-cart"></i>
            <span>Manage Order</span>
        </a>
    </div>
</div>
@endsection