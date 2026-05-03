<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product | Alpha Admin</title>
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
        }

        body {
            background-color: #f5f7fb;
            color: var(--dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header Styles */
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

        /* Main Content */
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

        /* Form Container */
        .form-container {
            max-width: 900px;
            margin: 0 auto;
        }

        .form-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 30px;
            box-shadow: var(--shadow);
        }

        /* Form Grid */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 25px;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }

        /* Form Styles */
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
            border-color: #e74c3c;
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%236c757d' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 16px;
            padding-right: 40px;
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
            line-height: 1.5;
        }

        .invalid-feedback {
            color: #e74c3c;
            font-size: 0.85rem;
            margin-top: 5px;
        }

        .form-help {
            color: var(--gray);
            font-size: 0.85rem;
            margin-top: 5px;
        }

        /* File Upload Styles */
        .file-upload {
            position: relative;
            margin-top: 8px;
        }

        .file-input {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
            z-index: 2;
        }

        .file-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 30px 20px;
            border: 2px dashed var(--light-gray);
            border-radius: 8px;
            background-color: var(--light);
            color: var(--gray);
            cursor: pointer;
            transition: var(--transition);
            text-align: center;
        }

        .file-label:hover {
            border-color: var(--primary);
            background-color: rgba(67, 97, 238, 0.05);
        }

        .file-label i {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: var(--primary);
        }

        .file-label span {
            font-size: 0.9rem;
            margin-top: 5px;
        }

        .file-preview {
            margin-top: 15px;
            display: none;
        }

        .file-preview img {
            max-width: 200px;
            max-height: 150px;
            border-radius: 8px;
            border: 1px solid var(--light-gray);
        }

        /* Radio Button Group */
        .radio-group {
            display: flex;
            gap: 30px;
            margin-top: 10px;
        }

        .radio-option {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .radio-option input[type="radio"] {
            width: 18px;
            height: 18px;
            accent-color: var(--primary);
            cursor: pointer;
        }

        .radio-option label {
            color: var(--dark);
            cursor: pointer;
            font-size: 0.95rem;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            display: inline-block;
        }

        .status-active {
            background-color: rgba(46, 204, 113, 0.2);
            color: #27ae60;
        }

        .status-inactive {
            background-color: rgba(231, 76, 60, 0.2);
            color: #c0392b;
        }

        /* Button Styles */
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

        .btn-link {
            background: none;
            color: var(--primary);
            padding: 12px 0;
        }

        .btn-link:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        /* Alert Styles */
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
            color: #27ae60;
            border: 1px solid rgba(46, 204, 113, 0.2);
        }

        .alert-error {
            background-color: rgba(231, 76, 60, 0.1);
            color: #c0392b;
            border: 1px solid rgba(231, 76, 60, 0.2);
        }

        /* Back Navigation */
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

        /* Responsive Design */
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

            .radio-group {
                flex-direction: column;
                gap: 15px;
            }

            .admin-header {
                padding: 15px 20px;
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

        /* Loading animation */
        .fa-spinner {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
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
            <a href="/manage-product" class="back-link">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Manage Products</span>
            </a>
        </div>

        <div class="page-header">
            <div class="page-title">
                <i class="fas fa-box"></i>
                <h1>Add New Product</h1>
            </div>
            <p class="page-description">Add a new product to your store inventory. Fill in all required fields marked with *</p>
        </div>

        <div class="form-container">
            <!-- Display Success Message -->
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Display Validation Errors -->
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
    <form id="productForm" enctype="multipart/form-data" method="POST">
        {{-- CSRF removed --}}
        
        <div class="form-grid">

            {{-- Product Name --}}
            <div class="form-group">
                <label class="form-label">
                    Product Name <span class="required">*</span>
                </label>
                <input type="text"
                       name="name"
                       id="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}"
                       required>
                @error('name')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            {{-- Category --}}
            <div class="form-group">
                <label class="form-label">
                    Category <span class="required">*</span>
                </label>
                <select name="category_id"
                        id="category_id"
                        class="form-control @error('category_id') is-invalid @enderror"
                        required>
                    <option value="">Select Category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            {{-- Price --}}
            <div class="form-group">
                <label class="form-label">
                    Price (₹) <span class="required">*</span>
                </label>
                <input type="number"
                       name="price"
                       id="price"
                       class="form-control @error('price') is-invalid @enderror"
                       step="0.01"
                       min="0"
                       value="{{ old('price') }}"
                       required>
                @error('price')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            {{-- Stock --}}
            <div class="form-group">
                <label class="form-label">
                    Stock Quantity <span class="required">*</span>
                </label>
                <input type="number"
                       name="stock"
                       id="stock"
                       class="form-control @error('stock') is-invalid @enderror"
                       min="0"
                       value="{{ old('stock') }}"
                       required>
                @error('stock')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

        </div>

        {{-- Image --}}
        <div class="form-group">
            <label class="form-label">Product Image</label>
            <div class="file-upload-area">
                <label for="image" id="fileLabel" class="file-label">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <span>Click to upload product image</span>
                    <span style="font-size: 0.8rem;">Supports: JPG, PNG, GIF (Max 2MB)</span>
                </label>
                <input type="file"
                       name="image"
                       id="image"
                       class="form-control-file @error('image') is-invalid @enderror"
                       accept="image/*">
                @error('image')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            
         
            <br>
        {{-- Description --}}
        <div class="form-group">
            <label class="form-label">
                Product Description <span class="required">*</span>
            </label>
            <textarea name="description"
                      id="description"
                      class="form-control @error('description') is-invalid @enderror"
                      rows="4"
                      required>{{ old('description') }}</textarea>
            @error('description')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        {{-- Buttons --}}
        <div class="form-actions">
            <button type="submit" id="submitBtn" class="btn btn-primary">
                <i class="fas fa-save"></i> Save Product
            </button>
            <button type="reset" class="btn btn-secondary">
                Reset
            </button>
        </div>

    </form>
</div>
            </div>
        </div>
    </main>

 <script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('productForm');
    const submitBtn = document.getElementById('submitBtn');
    const imageInput = document.getElementById('image');
    const filePreview = document.getElementById('filePreview');
    const imagePreview = document.getElementById('imagePreview');
    const fileLabel = document.getElementById('fileLabel');

    /* ================= IMAGE PREVIEW ================= */
    if (imageInput) {
        imageInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                const file = this.files[0];
                
                // File size validation (2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('File size must be less than 2MB');
                    this.value = '';
                    return;
                }
                
                // File type validation
                const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
                if (!allowedTypes.includes(file.type)) {
                    alert('Only JPG, PNG, and GIF files are allowed');
                    this.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function (e) {
                    imagePreview.src = e.target.result;
                    filePreview.style.display = 'block';
                    fileLabel.innerHTML = `
                        <i class="fas fa-check-circle text-success"></i>
                        <span>${file.name}</span>
                        <span style="font-size: 0.8rem;">
                            ${(file.size / 1024).toFixed(2)} KB
                        </span>
                    `;
                };
                reader.readAsDataURL(file);
            }
        });
    }

    /* ================= FORM VALIDATION ================= */
    function validateForm() {
        let isValid = true;
        
        // Required fields
        const requiredFields = ['name', 'category_id', 'price', 'stock', 'description'];
        requiredFields.forEach(field => {
            const input = document.getElementById(field);
            if (input) {
                if (!input.value.trim()) {
                    input.classList.add('is-invalid');
                    isValid = false;
                }
            }
        });

        // Price validation
        const priceInput = document.getElementById('price');
        if (priceInput && priceInput.value) {
            const price = parseFloat(priceInput.value);
            if (price < 0 || isNaN(price)) {
                priceInput.classList.add('is-invalid');
                isValid = false;
            }
        }

        // Stock validation
        const stockInput = document.getElementById('stock');
        if (stockInput && stockInput.value) {
            const stock = parseInt(stockInput.value);
            if (stock < 0 || isNaN(stock)) {
                stockInput.classList.add('is-invalid');
                isValid = false;
            }
        }

        return isValid;
    }

    /* ================= FORM SUBMIT ================= */
    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        
        // Clear previous errors
        document.querySelectorAll('.is-invalid').forEach(el => {
            el.classList.remove('is-invalid');
        });
        
        if (!validateForm()) {
            alert('Please fill all required fields correctly');
            return;
        }

        // Show loading state
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
        submitBtn.disabled = true;

        // Create FormData
        const formData = new FormData(form);
        
        // Add any additional data if needed
        formData.append('status', 'active');

        try {
            const response = await fetch('/api/products', {
                method: 'POST',
                body: formData,
                // No headers needed for FormData, browser sets automatically
            });

            const result = await response.json();

            if (response.ok) {
                // Success
                alert('✅ Product added successfully!');
                
                // Reset form
                form.reset();
                
                // Reset image preview
                if (filePreview) filePreview.style.display = 'none';
                if (imagePreview) imagePreview.src = '';
                if (fileLabel) {
                    fileLabel.innerHTML = `
                        <i class="fas fa-cloud-upload-alt"></i>
                        <span>Click to upload product image</span>
                        <span style="font-size: 0.8rem;">Supports: JPG, PNG, GIF (Max 2MB)</span>
                    `;
                }
                
                // Optional: Redirect or refresh page
                // window.location.reload();
            } else {
                // Show validation errors
                if (result.errors) {
                    Object.keys(result.errors).forEach(field => {
                        const input = document.querySelector(`[name="${field}"]`);
                        if (input) {
                            input.classList.add('is-invalid');
                            const errorSpan = input.nextElementSibling;
                            if (errorSpan && errorSpan.classList.contains('invalid-feedback')) {
                                errorSpan.textContent = result.errors[field][0];
                            }
                        }
                    });
                } else {
                    alert(result.message || '❌ Failed to save product');
                }
            }
        } catch (error) {
            console.error('Error:', error);
            alert('❌ Network error. Please try again.');
        } finally {
            // Reset button state
            submitBtn.innerHTML = '<i class="fas fa-save"></i> Save Product';
            submitBtn.disabled = false;
        }
    });

    /* ================= CLEAR VALIDATION ON INPUT ================= */
    document.querySelectorAll('.form-control').forEach(input => {
        input.addEventListener('input', function () {
            this.classList.remove('is-invalid');
            // Clear error message
            const errorSpan = this.nextElementSibling;
            if (errorSpan && errorSpan.classList.contains('invalid-feedback')) {
                errorSpan.textContent = '';
            }
        });
    });

    /* ================= PRICE FORMATTING ================= */
    const priceInput = document.getElementById('price');
    if (priceInput) {
        priceInput.addEventListener('blur', function () {
            if (this.value && !isNaN(this.value)) {
                this.value = parseFloat(this.value).toFixed(2);
            }
        });
    }

    /* ================= RESET BUTTON ================= */
    form.querySelector('button[type="reset"]').addEventListener('click', function() {
        // Clear validation errors
        document.querySelectorAll('.is-invalid').forEach(el => {
            el.classList.remove('is-invalid');
        });
        
        // Reset image preview
        if (filePreview) filePreview.style.display = 'none';
        if (imagePreview) imagePreview.src = '';
        if (fileLabel) {
            fileLabel.innerHTML = `
                <i class="fas fa-cloud-upload-alt"></i>
                <span>Click to upload product image</span>
                <span style="font-size: 0.8rem;">Supports: JPG, PNG, GIF (Max 2MB)</span>
            `;
        }
    });
});
</script>

</body>
</html>