<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Delivery Boy | Alpha Admin</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/adddata/adddelivery.css') }}">
</head>
<body>

<!-- Header -->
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

<!-- Main Content -->
<main class="main-content">

    <div class="back-navigation">
        <a href="{{ url('manage-delivery') }}" class="back-link">
            <i class="fas fa-arrow-left"></i>
            <span>Back to Manage Delivery</span>
        </a>
    </div>

    <div class="page-header">
        <div class="page-title">
            <i class="fas fa-motorcycle"></i>
            <h1>Add New Delivery Boy</h1>
        </div>
        <p class="page-description">
            Add a new delivery boy to your team. Fill in all required fields marked with *
        </p>
    </div>

    <div class="form-container">

        {{-- Success Message --}}
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        {{-- Validation Errors --}}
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

        <div class="form-card">

            <!-- ✅ ONLY FIX: action route added -->
            <form method="POST"
                  action="{{ route('deliveryboy.store') }}"
                  id="deliveryBoyForm"
                  enctype="multipart/form-data">

                @csrf

                <div class="form-grid">

                    <div class="form-group">
                        <label for="name" class="form-label">
                            Delivery Boy Name <span class="required">*</span>
                        </label>
                        <input type="text"
                               id="name"
                               name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="e.g., John Smith"
                               value="{{ old('name') }}"
                               required autofocus>
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <div class="form-help">Enter full name of delivery boy</div>
                    </div>

                    <div class="form-group">
                        <label for="mobile" class="form-label">
                            Mobile Number <span class="required">*</span>
                        </label>
                        <input type="text"
                               id="mobile"
                               name="mobile"
                               class="form-control @error('mobile') is-invalid @enderror"
                               placeholder="e.g., +1 (555) 123-4567"
                               value="{{ old('mobile') }}"
                               required>
                        @error('mobile')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <div class="form-help">Include country code if applicable</div>
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">
                            Email Address <span class="required">*</span>
                        </label>
                        <input type="email"
                               id="email"
                               name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="e.g., john.smith@example.com"
                               value="{{ old('email') }}"
                               required>
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <div class="form-help">Will be used for login and notifications</div>
                    </div>

                    <!-- 🔒 PASSWORD FIELD KEPT (UI SAME) -->
                    <div class="form-group">
                        <label for="password" class="form-label">
                            Password <span class="required">*</span>
                        </label>
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control"
                               placeholder="Auto generated & emailed"
                               disabled>
                        <div class="form-help">
                            Password will be auto-generated and sent via email
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="vehicle_type" class="form-label">
                            Vehicle Type <span class="required">*</span>
                        </label>
                        <select id="vehicle_type"
                                name="vehicle_type"
                                class="form-control @error('vehicle_type') is-invalid @enderror"
                                required>
                            <option value="">Select Vehicle Type</option>
                            <option value="bike" {{ old('vehicle_type') == 'bike' ? 'selected' : '' }}>Bike</option>
                            <option value="cycle" {{ old('vehicle_type') == 'cycle' ? 'selected' : '' }}>Cycle</option>
                            <option value="car" {{ old('vehicle_type') == 'car' ? 'selected' : '' }}>Car</option>
                        </select>
                        @error('vehicle_type')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <div class="form-help">Select the primary vehicle used for delivery</div>
                    </div>

                    <div class="form-group">
                        <label for="license_number" class="form-label">
                            License Number
                        </label>
                        <input type="text"
                               id="license_number"
                               name="license_number"
                               class="form-control @error('license_number') is-invalid @enderror"
                               placeholder="e.g., DL1234567890"
                               value="{{ old('license_number') }}">
                        @error('license_number')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <div class="form-help">Driver's license or vehicle registration number</div>
                    </div>

                </div>

                <div class="form-group">
                    <label class="form-label">
                        Status <span class="required">*</span>
                    </label>

                    <div class="radio-group">
                        <div class="radio-option">
                            <input type="radio"
                                   id="status_active"
                                   name="status"
                                   value="active"
                                   {{ old('status', 'active') == 'active' ? 'checked' : '' }}>
                            <label for="status_active">
                                <span class="status-badge status-active">Active</span>
                            </label>
                        </div>

                        <div class="radio-option">
                            <input type="radio"
                                   id="status_inactive"
                                   name="status"
                                   value="inactive"
                                   {{ old('status') == 'inactive' ? 'checked' : '' }}>
                            <label for="status_inactive">
                                <span class="status-badge status-inactive">Inactive</span>
                            </label>
                        </div>
                    </div>

                    @error('status')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror

                    <div class="form-help">
                        Active delivery boys can receive delivery assignments
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i>
                        <span>Add Delivery Boy</span>
                    </button>

                    <button type="reset" class="btn btn-secondary">
                        <i class="fas fa-redo"></i>
                        <span>Reset Form</span>
                    </button>

                    <a href="{{ url('manage-delivery') }}" class="btn btn-link">
                        <i class="fas fa-times"></i>
                        <span>Cancel</span>
                    </a>
                </div>

            </form>
        </div>
    </div>
</main>

<script src="{{ asset('js/adddata/adddelivery.js') }}"></script>
</body>
</html>
