@extends('layouts.master')

@section('title', 'Manage Order')

@section('top-bar')
<div class="top-bar">
    <div class="menu-toggle" id="menuToggle">
        <i class="fas fa-bars"></i>
    </div>
    
    <div class="page-title">
        <h1>Manage Order</h1>
        <p>View and manage customer orders.</p>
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



<style>
/* Table container fixed height feeling */
.table-container {
    min-height: 350px;   /* adjust as needed */
}

/* Smooth row delete animation */
tr {
    transition: all 0.3s ease;
}

tr.row-delete {
    opacity: 0;
    transform: translateX(-20px);
}
</style>




@section('content')
<div id="manage-order" class="page">
    <div class="page-content">
        <h2>Manage Orders</h2>
        <p class="page-description">View, update, and manage customer orders and their status.</p>
        
       
        
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                      
                    </tr>
                </thead>
                <tbody>
                     @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->order_number }}</td>
                        <td> {{ $order->name  }}</td>
                        <td>{{ $order->created_at->format('Y-m-d') }}</td>
                        <td> {{ $order->order_items_count }}</td>
                        <td>₹{{ number_format($order->total_amount, 2) }}</td>
                        <td><span class="status processing">{{ $order->order_status }}</span></td>
                      
                    </tr>
               
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

