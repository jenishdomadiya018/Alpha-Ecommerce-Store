@extends('layouts.master')

@section('title', 'View Payment')

@section('top-bar')
<div class="top-bar">
    <div class="menu-toggle" id="menuToggle">
        <i class="fas fa-bars"></i>
    </div>
    
    <div class="page-title">
        <h1>View Payment</h1>
        <p>Monitor payment transactions and status.</p>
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
<div id="view-payment" class="page">
    <div class="page-content">
        <h2>View Payments</h2>
        <p class="page-description">Monitor payment transactions, status, and financial records.</p>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value">{{ $totalCardPayments }}</div>
                <div class="stat-label">Total Payment</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $successfulPayments }}</div>
                <div class="stat-label">Successful Payments</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $pendingPayments }}</div>
                <div class="stat-label">Pending Payments</div>
            </div>
        </div>
        
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Transaction ID</th>
                        <th>Order NO</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Method</th>
                        <th>Amount</th>
                        <th>Status</th>
                       
                    </tr>
                </thead>
                <tbody>
                        @foreach($payments as $payment)
                    <tr>
                        <td>{{ $payment->transaction_id }}</td>
                        <td>{{ $payment->order_number }}</td>
                        <td>{{ $payment->name }}</td>
                        <td>{{ date('Y-m-d', strtotime($payment->created_at)) }}</td>
                        <td>{{ $payment->payment_method }}</td>
                        <td>₹{{ $payment->amount }}</td>
                        <td><span class="status {{ $payment->payment_status == 'paid' ? 'paid' : 'pending' }}">
                        {{ ucfirst($payment->payment_status) }}
                    </span></td>
                       
                    </tr>
                  
                     @endforeach
                 
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection