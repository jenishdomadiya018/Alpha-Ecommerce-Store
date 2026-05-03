@extends('layouts.master')

@section('title', 'Manage User')

@section('top-bar')
<div class="top-bar">
    <div class="menu-toggle" id="menuToggle">
        <i class="fas fa-bars"></i>
    </div>
    
    <div class="page-title">
        <h1>Manage User</h1>
        <p>Manage user accounts and permissions.</p>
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
<div id="manage-user" class="page">
    <div class="page-content">
        <h2>Manage Users</h2>
        <p class="page-description">Add, update, remove or verify user accounts in the system.</p>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value">{{ $totalUsers }}</div>
                <div class="stat-label">Total Users</div>
            </div>
           
            <div class="stat-card">
                <div class="stat-value">{{ $newUsers }}</div>
                <div class="stat-label">New This Month</div>
            </div>
        </div>
        
       
        
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Join Date</th>
                        <th>Orders</th>
                       
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                     @foreach($users as $user)
                    <tr>
                        <td>#{{ $user->id }}</td>
                        <td>{{ $user->first_name }} {{ $user->last_name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->created_at->format('d M Y') }}</td>
                        <td>{{ $user->orders_count }}</td>
                     
                        <td>
                    <form action="{{ route('users.delete', $user->id) }}"
                         method="POST"
                         style="display:inline;">
                         @csrf
                         @method('DELETE')

                         <button class="btn-icon delete"
                         onclick="return confirm('Are you sure?')">
                         <i class="fas fa-trash"></i>
                         </button>
                     </form>


                        </td>
                    </tr>
                      @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>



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


@endsection