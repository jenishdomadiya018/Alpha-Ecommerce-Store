<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Order | Alpha Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #7209b7;
            --accent: #f72585;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --light-gray: #e9ecef;
            --border-radius: 12px;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
            --success: #27ae60;
            --warning: #f39c12;
            --danger: #e74c3c;
            --info: #3498db;
            --pending: #f39c12;
            --processing: #3498db;
            --shipped: #9b59b6;
            --delivered: #27ae60;
            --cancelled: #e74c3c;
        }

        body {
            background-color: #f5f7fb;
            color: var(--dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .admin-header {
            background: white;
            box-shadow: var(--shadow);
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .menu-toggle {
            font-size: 1.5rem;
            color: var(--dark);
            cursor: pointer;
            background: none;
            border: none;
        }

        .logo h2 {
            color: var(--primary);
            font-size: 1.5rem;
        }

        .logo span {
            color: var(--accent);
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }

        .main-content {
            flex: 1;
            padding: 30px;
        }

        .page-header {
            margin-bottom: 30px;
        }

        .page-title {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 10px;
        }

        .page-title h1 {
            font-size: 1.8rem;
            color: var(--dark);
        }

        .page-title i {
            color: var(--primary);
            font-size: 1.5rem;
        }

        .page-description {
            color: var(--gray);
            font-size: 0.95rem;
        }

        .form-container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .form-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 30px;
            box-shadow: var(--shadow);
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
            font-size: 0.95rem;
        }

        .form-label .required {
            color: var(--accent);
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--light-gray);
            border-radius: 8px;
            font-size: 1rem;
            transition: var(--transition);
            background-color: white;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }

        .form-control.is-invalid {
            border-color: var(--danger);
        }

        .invalid-feedback {
            color: var(--danger);
            font-size: 0.85rem;
            margin-top: 5px;
        }

        .form-help {
            color: var(--gray);
            font-size: 0.85rem;
            margin-top: 5px;
        }

        .order-status {
            display: inline-block;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pending {
            background-color: rgba(243, 156, 18, 0.2);
            color: var(--pending);
        }

        .status-processing {
            background-color: rgba(52, 152, 219, 0.2);
            color: var(--processing);
        }

        .status-shipped {
            background-color: rgba(155, 89, 182, 0.2);
            color: var(--shipped);
        }

        .status-delivered {
            background-color: rgba(46, 204, 113, 0.2);
            color: var(--delivered);
        }

        .status-cancelled {
            background-color: rgba(231, 76, 60, 0.2);
            color: var(--cancelled);
        }

        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 40px;
            padding-top: 25px;
            border-top: 1px solid var(--light-gray);
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 1rem;
        }

        .btn i {
            font-size: 1rem;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }

        .btn-secondary {
            background-color: var(--light-gray);
            color: var(--dark);
        }

        .btn-secondary:hover {
            background-color: #dde1e7;
            transform: translateY(-2px);
        }

        .btn-danger {
            background-color: var(--danger);
            color: white;
        }

        .btn-danger:hover {
            background-color: #c0392b;
            transform: translateY(-2px);
        }

        .btn-link {
            background: none;
            color: var(--primary);
            padding: 12px 0;
        }

        .btn-link:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.95rem;
        }

        .alert i {
            font-size: 1.2rem;
        }

        .alert-success {
            background-color: rgba(46, 204, 113, 0.1);
            color: var(--success);
            border: 1px solid rgba(46, 204, 113, 0.2);
        }

        .alert-error {
            background-color: rgba(231, 76, 60, 0.1);
            color: var(--danger);
            border: 1px solid rgba(231, 76, 60, 0.2);
        }

        .back-navigation {
            margin-bottom: 20px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: var(--transition);
        }

        .back-link:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 25px;
        }

        .form-row .form-group {
            flex: 1;
            margin-bottom: 0;
        }

        .order-details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .order-section {
            background: var(--light);
            border-radius: 8px;
            padding: 20px;
            border: 1px solid var(--light-gray);
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            color: var(--primary);
            font-size: 1.1rem;
            font-weight: 600;
        }

        .section-title i {
            font-size: 1rem;
        }

        .info-item {
            margin-bottom: 12px;
            display: flex;
            justify-content: space-between;
            border-bottom: 1px dashed #e0e0e0;
            padding-bottom: 10px;
        }

        .info-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .info-label {
            color: var(--gray);
            font-size: 0.9rem;
        }

        .info-value {
            font-weight: 500;
            text-align: right;
            color: var(--dark);
            font-size: 0.95rem;
        }

        .info-value.price {
            font-weight: 600;
            color: var(--primary);
        }

        .products-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .products-table th {
            background-color: var(--light-gray);
            padding: 12px 15px;
            text-align: left;
            font-weight: 600;
            color: var(--dark);
            font-size: 0.9rem;
        }

        .products-table td {
            padding: 15px;
            border-bottom: 1px solid var(--light-gray);
            font-size: 0.9rem;
        }

        .products-table tr:last-child td {
            border-bottom: none;
        }

        .product-image-cell {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .product-image-small {
            width: 40px;
            height: 40px;
            border-radius: 6px;
            object-fit: cover;
            border: 1px solid var(--light-gray);
        }

        .timeline {
            margin-top: 20px;
            position: relative;
        }

        .timeline:before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 2px;
            background-color: var(--light-gray);
        }

        .timeline-item {
            display: flex;
            margin-bottom: 20px;
            position: relative;
        }

        .timeline-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background-color: white;
            border: 2px solid var(--light-gray);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            z-index: 1;
            color: var(--gray);
            font-size: 0.8rem;
        }

        .timeline-content {
            flex: 1;
            padding-bottom: 5px;
        }

        .timeline-date {
            font-size: 0.8rem;
            color: var(--gray);
            margin-bottom: 5px;
        }

        .timeline-title {
            font-weight: 500;
            font-size: 0.95rem;
            color: var(--dark);
            margin-bottom: 5px;
        }

        .timeline-desc {
            font-size: 0.85rem;
            color: var(--gray);
        }

        .timeline-item.active .timeline-icon {
            border-color: var(--primary);
            background-color: var(--primary);
            color: white;
        }

        .timeline-item.active .timeline-title {
            color: var(--primary);
        }

        .admin-only-badge {
            display: inline-block;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: 600;
            margin-left: 10px;
            vertical-align: middle;
        }

        .select-wrapper {
            position: relative;
        }

        .select-wrapper:after {
            content: '\f107';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
            color: var(--gray);
        }

        select.form-control {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            padding-right: 40px;
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 20px;
            }

            .form-card {
                padding: 25px 20px;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }

            .admin-header {
                padding: 15px 20px;
            }

            .form-row {
                flex-direction: column;
                gap: 25px;
            }

            .order-details-grid {
                grid-template-columns: 1fr;
            }

            .products-table {
                display: block;
                overflow-x: auto;
            }
        }

        @media (max-width: 480px) {
            .main-content {
                padding: 15px;
            }

            .form-card {
                padding: 20px 15px;
            }

            .page-title h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <div class="header-left">
            <button class="menu-toggle">
                <i class="fas fa-bars"></i>
            </button>
            <div class="logo">
                <h2>Alpha <span>Admin</span></h2>
            </div>
        </div>
        <div class="header-right">
            <div class="user-avatar">A</div>
            <div>
                <h4>Admin User</h4>
                <p>Super Administrator</p>
            </div>
        </div>
    </header>

    <main class="main-content">
        <div class="back-navigation">
            <a href="#" class="back-link">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Manage Orders</span>
            </a>
        </div>

        <div class="page-header">
            <div class="page-title">
                <i class="fas fa-shopping-cart"></i>
                <h1>Edit Order: #{{ $order->order_number }}</h1>
                <span class="order-status status-{{ strtolower($order->status) }}">{{ $order->status }}</span>
            </div>
            <p class="page-description">View order details and update order status (Admin only action).</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <div>
                    <strong>Please fix the following errors:</strong>
                    <ul style="margin-top: 5px; padding-left: 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="form-container">
            <div class="form-card">
                <form action="{{ route('update-order', $order->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="order-details-grid">
                        <div class="order-section">
                            <div class="section-title">
                                <i class="fas fa-user"></i>
                                <span>Customer Information</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Customer Name</span>
                                <span class="info-value">{{ $order->customer_name }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Email</span>
                                <span class="info-value">{{ $order->customer_email }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Phone</span>
                                <span class="info-value">{{ $order->customer_phone }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Order Date</span>
                                <span class="info-value">{{ $order->created_at->format('M d, Y h:i A') }}</span>
                            </div>
                        </div>

                        <div class="order-section">
                            <div class="section-title">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Shipping Information</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Address</span>
                                <span class="info-value">{{ $order->shipping_address }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">City</span>
                                <span class="info-value">{{ $order->shipping_city }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">State/ZIP</span>
                                <span class="info-value">{{ $order->shipping_state }} {{ $order->shipping_zip }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Country</span>
                                <span class="info-value">{{ $order->shipping_country }}</span>
                            </div>
                        </div>

                        <div class="order-section">
                            <div class="section-title">
                                <i class="fas fa-receipt"></i>
                                <span>Payment & Billing</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Payment Method</span>
                                <span class="info-value">{{ $order->payment_method }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Payment Status</span>
                                <span class="info-value">
                                    <span class="order-status status-{{ strtolower($order->payment_status) }}">
                                        {{ $order->payment_status }}
                                    </span>
                                </span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Transaction ID</span>
                                <span class="info-value">{{ $order->transaction_id ?? 'N/A' }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Last Updated</span>
                                <span class="info-value">{{ $order->updated_at->format('M d, Y h:i A') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="order-section">
                        <div class="section-title">
                            <i class="fas fa-boxes"></i>
                            <span>Order Items</span>
                        </div>
                        
                        <table class="products-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="product-image-cell">
                                            @if($item->product->image)
                                                <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="product-image-small">
                                            @else
                                                <img src="https://via.placeholder.com/40x40?text=No+Image" alt="No Image" class="product-image-small">
                                            @endif
                                            <span>{{ $item->product->name }}</span>
                                        </div>
                                    </td>
                                    <td>${{ number_format($item->price, 2) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>${{ number_format($item->price * $item->quantity, 2) }}</td>
                                </tr>
                                @endforeach
                                <tr style="background-color: #f9f9f9; font-weight: 600;">
                                    <td colspan="3" style="text-align: right;">Subtotal:</td>
                                    <td>${{ number_format($order->subtotal, 2) }}</td>
                                </tr>
                                <tr style="background-color: #f9f9f9; font-weight: 600;">
                                    <td colspan="3" style="text-align: right;">Shipping:</td>
                                    <td>${{ number_format($order->shipping_cost, 2) }}</td>
                                </tr>
                                <tr style="background-color: #f9f9f9; font-weight: 600;">
                                    <td colspan="3" style="text-align: right;">Tax:</td>
                                    <td>${{ number_format($order->tax_amount, 2) }}</td>
                                </tr>
                                <tr style="background-color: #f9f9f9; font-weight: 600; font-size: 1.1rem;">
                                    <td colspan="3" style="text-align: right;">Total Amount:</td>
                                    <td class="price">${{ number_format($order->total_amount, 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <div class="order-section">
                                <div class="section-title">
                                    <i class="fas fa-history"></i>
                                    <span>Order Status History</span>
                                </div>
                                
                                <div class="timeline">
                                    @foreach($order->statusHistory as $history)
                                    <div class="timeline-item {{ $loop->last ? 'active' : '' }}">
                                        <div class="timeline-icon">
                                            @switch($history->status)
                                                @case('pending')
                                                    <i class="fas fa-clock"></i>
                                                    @break
                                                @case('processing')
                                                    <i class="fas fa-cog"></i>
                                                    @break
                                                @case('shipped')
                                                    <i class="fas fa-shipping-fast"></i>
                                                    @break
                                                @case('delivered')
                                                    <i class="fas fa-check-circle"></i>
                                                    @break
                                                @case('cancelled')
                                                    <i class="fas fa-times-circle"></i>
                                                    @break
                                                @default
                                                    <i class="fas fa-info-circle"></i>
                                            @endswitch
                                        </div>
                                        <div class="timeline-content">
                                            <div class="timeline-date">{{ $history->created_at->format('M d, Y h:i A') }}</div>
                                            <div class="timeline-title">
                                                {{ ucfirst($history->status) }}
                                                @if($history->admin_note)
                                                    <span class="admin-only-badge">Admin Note</span>
                                                @endif
                                            </div>
                                            @if($history->admin_note)
                                                <div class="timeline-desc">{{ $history->admin_note }}</div>
                                            @endif
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="order-section">
                                <div class="section-title">
                                    <i class="fas fa-cog"></i>
                                    <span>Admin Actions</span>
                                    <span class="admin-only-badge">Admin Only</span>
                                </div>
                                
                                <div class="form-group">
                                    <label for="status" class="form-label">
                                        Order Status <span class="required">*</span>
                                        <span class="admin-only-badge">Admin Only</span>
                                    </label>
                                    <div class="select-wrapper">
                                        <select id="status" 
                                                name="status" 
                                                class="form-control @error('status') is-invalid @enderror"
                                                required
                                                {{ Auth::user()->is_admin ? '' : 'disabled' }}>
                                            <option value="pending" {{ old('status', $order->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="processing" {{ old('status', $order->status) == 'processing' ? 'selected' : '' }}>Processing</option>
                                            <option value="shipped" {{ old('status', $order->status) == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                            <option value="delivered" {{ old('status', $order->status) == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                            <option value="cancelled" {{ old('status', $order->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                        </select>
                                    </div>
                                    @error('status')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <div class="form-help">
                                        Only administrators can change the order status. 
                                        @if(!Auth::user()->is_admin)
                                            <strong class="text-danger">You don't have permission to change status.</strong>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="admin_note" class="form-label">
                                        Admin Note (Optional)
                                        <span class="admin-only-badge">Admin Only</span>
                                    </label>
                                    <textarea 
                                        id="admin_note" 
                                        name="admin_note" 
                                        class="form-control @error('admin_note') is-invalid @enderror"
                                        rows="4"
                                        placeholder="Add internal notes about this status change..."
                                        {{ Auth::user()->is_admin ? '' : 'disabled' }}
                                    >{{ old('admin_note') }}</textarea>
                                    @error('admin_note')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <div class="form-help">Internal note visible only to administrators.</div>
                                </div>

                                @if(!Auth::user()->is_admin)
                                    <div class="alert alert-error">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        <div>
                                            <strong>Permission Required</strong>
                                            <p>Only administrators can modify order status. Contact your system administrator if you need to change the order status.</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        @if(Auth::user()->is_admin)
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> 
                                Update Order Status
                            </button>
                        @else
                            <button type="button" class="btn btn-primary" disabled title="Admin permission required">
                                <i class="fas fa-lock"></i> 
                                Admin Permission Required
                            </button>
                        @endif
                        
                        <a href="#" class="btn btn-secondary">
                            <i class="fas fa-print"></i> 
                            Print Invoice
                        </a>
                        
                        <a href="#" class="btn btn-link">
                            <i class="fas fa-times"></i> 
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Order edit page loaded');
            
            // Status change confirmation
            const statusSelect = document.getElementById('status');
            if (statusSelect) {
                statusSelect.addEventListener('change', function() {
                    const newStatus = this.value;
                    const currentStatus = "{{ $order->status }}";
                    
                    if (newStatus === 'cancelled' && currentStatus !== 'cancelled') {
                        if (!confirm('Are you sure you want to cancel this order? This action cannot be undone.')) {
                            this.value = currentStatus;
                            return;
                        }
                    }
                    
                    if (newStatus === 'delivered' && currentStatus !== 'delivered') {
                        if (!confirm('Mark this order as delivered? Please ensure the customer has received the items.')) {
                            this.value = currentStatus;
                            return;
                        }
                    }
                });
            }
            
            // Form submission handler for admin users
            const form = document.querySelector('form');
            if (form) {
                form.addEventListener('submit', function(e) {
                    // If user is not admin, prevent form submission
                    @if(!Auth::user()->is_admin)
                        e.preventDefault();
                        alert('Only administrators can update order status.');
                        return false;
                    @endif
                    
                    // Validate status change
                    const status = document.getElementById('status').value;
                    const currentStatus = "{{ $order->status }}";
                    
                    if (status === currentStatus) {
                        if (!confirm('No status change detected. Do you want to update anyway?')) {
                            e.preventDefault();
                            return false;
                        }
                    }
                    
                    // Show loading indicator
                    const submitBtn = form.querySelector('button[type="submit"]');
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
                    submitBtn.disabled = true;
                    
                    console.log('Order update form submitted');
                    return true;
                });
            }
            
            // Print invoice button
            const printBtn = document.querySelector('.btn-secondary');
            if (printBtn) {
                printBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    window.open("#", '_blank');
                });
            }
        });
    </script>
</body>
</html>