@extends('layouts.master')

@section('title', 'Manage Delivery')

@section('top-bar')
<div class="top-bar">
    <div class="menu-toggle" id="menuToggle">
        <i class="fas fa-bars"></i>
    </div>
    
    <div class="page-title">
        <h1>Manage Delivery</h1>
        <p>Manage delivery personnel and tracking.</p>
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
<div id="manage-delivery" class="page">
    <div class="page-content">
        <h2>Manage Delivery</h2>
        <p class="page-description">Manage delivery personnel, track shipments, and assign orders.</p>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value">{{ $totalActiveDeliveryBoys }}</div>
                <div class="stat-label">Active Delivery Boys</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $todaysDeliveries }}</div>
                <div class="stat-label">Today's Deliveries</div>
            </div>
        </div>
        
        <div class="action-buttons" style="margin-bottom: 25px;">
            <a href="{{ route('add-deliveryboy') }}" style="text-decoration: none;" class="btn btn-primary">
                <i class="fas fa-plus"></i> 
                <span>Add Delivery Boy</span>
            </a>
        </div>
        
        <!-- DELIVERY BOYS TABLE -->
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Vehicle</th>
                        <th>Deliveries</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($deliveryBoys as $boy)
                    <tr>
                        <td>{{ $boy->id }}</td>
                        <td>{{ $boy->name }}</td>
                        <td>{{ $boy->mobile }}</td>
                        <td>{{ ucfirst($boy->vehicle_type) }}</td>
                        <td>{{ $boy->orders_count }}</td>
                        <td>
                            @if($boy->status === 'active')
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-danger">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                <form action="{{ route('deliveryboy.destroy', $boy->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this delivery boy?');"
                                      style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-icon delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- PENDING DELIVERIES -->
        <h3 style="margin-top: 40px;">Pending Deliveries</h3>
        <div class="table-container" style="margin-top: 20px;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Address</th>
                        <th>Assigned To</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="pending-deliveries-body">
                    <tr>
                        <td colspan="5" style="text-align:center;">Loading...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- API SCRIPT -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    fetch("http://127.0.0.1:8000/api/pending-deliveries")
        .then(response => response.json())
        .then(response => {

            let tbody = document.getElementById("pending-deliveries-body");
            tbody.innerHTML = "";

            if (!response.status || !response.data || response.data.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" style="text-align:center;">No Pending Deliveries</td>
                    </tr>
                `;
                return;
            }

            response.data.forEach(order => {

                let statusClass = order.status === 'In Transit' ? 'processing' : 'pending';

                tbody.innerHTML += `
                    <tr>
                        <td>${order.order_number}</td>
                        <td>${order.name}</td>
                        <td>${order.address}</td>
                        <td>${order.assigned_to ?? 'Not Assigned'}</td>
                        <td>
                            <span class="status ${statusClass}">
                                ${order.status}
                            </span>
                        </td>
                    </tr>
                `;
            });

        })
        .catch(error => {
            console.error("Error fetching deliveries:", error);

            document.getElementById("pending-deliveries-body").innerHTML = `
                <tr>
                    <td colspan="5" style="text-align:center; color:red;">
                        Failed to load deliveries
                    </td>
                </tr>
            `;
        });

});
</script>

@endsection
