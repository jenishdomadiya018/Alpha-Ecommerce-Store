<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product | Alpha Admin</title>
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
            max-width: 900px;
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
            color: var(--success);
        }

        .status-inactive {
            background-color: rgba(231, 76, 60, 0.2);
            color: var(--danger);
        }

        .stock-badge {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 500;
            margin-left: 8px;
        }

        .stock-low {
            background-color: rgba(243, 156, 18, 0.2);
            color: var(--warning);
        }

        .stock-out {
            background-color: rgba(231, 76, 60, 0.2);
            color: var(--danger);
        }

        .stock-available {
            background-color: rgba(46, 204, 113, 0.2);
            color: var(--success);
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

        .input-group {
            display: flex;
            align-items: center;
            position: relative;
        }

        .input-group .prefix {
            position: absolute;
            left: 15px;
            color: var(--gray);
            font-weight: 500;
        }

        .input-group .form-control {
            padding-left: 40px;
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

        .product-image-preview {
            margin-top: 15px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .image-preview-item {
            width: 120px;
            height: 120px;
            border-radius: 8px;
            overflow: hidden;
            position: relative;
            border: 2px solid var(--light-gray);
            background-color: #f8f9fa;
        }

        .image-preview-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .image-remove-btn {
            position: absolute;
            top: 5px;
            right: 5px;
            background-color: rgba(231, 76, 60, 0.8);
            color: white;
            border: none;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 0.8rem;
            z-index: 10;
        }

        .image-change-btn {
            position: absolute;
            top: 5px;
            left: 5px;
            background-color: rgba(52, 152, 219, 0.8);
            color: white;
            border: none;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 0.8rem;
            z-index: 10;
        }

        .image-change-btn:hover {
            background-color: rgba(52, 152, 219, 1);
            transform: scale(1.1);
        }

        .image-remove-btn:hover {
            background-color: rgba(231, 76, 60, 1);
            transform: scale(1.1);
        }

        .image-actions {
            margin-top: 10px;
            display: flex;
            gap: 10px;
        }

        .image-action-btn {
            background: none;
            border: none;
            color: var(--primary);
            cursor: pointer;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 5px 10px;
            border-radius: 4px;
            transition: var(--transition);
        }

        .image-action-btn:hover {
            background-color: var(--light-gray);
        }

        .rich-text-editor {
            border: 1px solid var(--light-gray);
            border-radius: 8px;
            overflow: hidden;
        }

        .editor-toolbar {
            background-color: var(--light-gray);
            padding: 10px;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            border-bottom: 1px solid var(--light-gray);
        }

        .editor-btn {
            background: white;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
        }

        .editor-btn:hover {
            background-color: #f0f0f0;
        }

        .editor-content {
            min-height: 200px;
            padding: 15px;
            font-size: 1rem;
            line-height: 1.6;
            outline: none;
        }

        .editor-content:focus {
            outline: none;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: var(--light);
            border-radius: 8px;
            padding: 15px;
            border: 1px solid var(--light-gray);
        }

        .stat-label {
            font-size: 0.85rem;
            color: var(--gray);
            margin-bottom: 5px;
        }

        .stat-value {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--dark);
        }

        #no-images-placeholder {
            width: 100%;
            text-align: center;
            padding: 40px 20px;
            border: 2px dashed var(--light-gray);
            border-radius: 8px;
            background-color: rgba(248, 249, 250, 0.5);
        }

        .image-change-input {
            display: none;
        }

        .no-images-message {
            width: 100%;
            text-align: center;
            padding: 20px;
            color: var(--gray);
            font-style: italic;
        }

        .image-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .image-preview-item:hover .image-overlay {
            opacity: 1;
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

            .radio-group {
                flex-direction: column;
                gap: 15px;
            }

            .admin-header {
                padding: 15px 20px;
            }

            .form-row {
                flex-direction: column;
                gap: 25px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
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
                <span>Back to Manage Products</span>
            </a>
        </div>

        <div class="page-header">
            <div class="page-title">
                <i class="fas fa-box-open"></i>
                <h1>Edit Product: {{ $product->name }}</h1>
            </div>
            <p class="page-description">Update product information, pricing, inventory, and media.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Current Price</div>
                <div class="stat-value">₹{{ number_format($product->price, 2) }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Current Stock</div>
                <div class="stat-value">{{ $product->stock }} units</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Category</div>
                <div class="stat-value">{{ $product->category->name ?? 'Uncategorized' }}</div>
            </div>
        </div>

        <div class="form-container">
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

            <div class="form-card">
                <form action="{{ route('update-product', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="name" class="form-label">
                            Product Name <span class="required">*</span>
                        </label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               class="form-control @error('name') is-invalid @enderror" 
                               value="{{ old('name', $product->name) }}" 
                               placeholder="e.g., Logitech MX Master 3 Wireless Mouse" 
                               required 
                               autofocus>
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <div class="form-help">Enter the full product name (5-200 characters)</div>
                    </div>

                    <div class="form-group">
                        <label for="description" class="form-label">
                            Product Description <span class="required">*</span>
                        </label>
                        <div class="rich-text-editor">
                            <div class="editor-toolbar">
                                <button type="button" class="editor-btn" data-command="bold" title="Bold">
                                    <i class="fas fa-bold"></i>
                                </button>
                                <button type="button" class="editor-btn" data-command="italic" title="Italic">
                                    <i class="fas fa-italic"></i>
                                </button>
                                <button type="button" class="editor-btn" data-command="underline" title="Underline">
                                    <i class="fas fa-underline"></i>
                                </button>
                                <button type="button" class="editor-btn" data-command="insertUnorderedList" title="Bullet List">
                                    <i class="fas fa-list-ul"></i>
                                </button>
                                <button type="button" class="editor-btn" data-command="insertOrderedList" title="Numbered List">
                                    <i class="fas fa-list-ol"></i>
                                </button>
                                <button type="button" class="editor-btn" data-command="createLink" title="Insert Link">
                                    <i class="fas fa-link"></i>
                                </button>
                            </div>
                            <div 
                                id="description" 
                                class="editor-content @error('description') is-invalid @enderror"
                                contenteditable="true"
                                data-placeholder="Describe the product features, specifications, and benefits..."
                            >{!! old('description', $product->description) !!}</div>
                            <textarea 
                                name="description" 
                                id="description-hidden" 
                                style="display: none;" 
                                required></textarea>
                        </div>
                        @error('description')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <div class="form-help">Detailed description helps customers understand the product better</div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="price" class="form-label">
                                Price <span class="required">*</span>
                            </label>
                            <div class="input-group">
                                <span class="prefix">$</span>
                                <input type="number" 
                                       id="price" 
                                       name="price" 
                                       class="form-control @error('price') is-invalid @enderror"
                                       value="{{ old('price', $product->price) }}" 
                                       min="0" 
                                       step="0.01"
                                       placeholder="99.99"
                                       required>
                            </div>
                            @error('price')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                            <div class="form-help">Set the retail price in USD</div>
                        </div>

                        <div class="form-group">
                            <label for="stock" class="form-label">
                                Stock Quantity <span class="required">*</span>
                                @php
                                    $stockClass = '';
                                    if($product->stock <= 0) {
                                        $stockClass = 'stock-out';
                                    } elseif($product->stock <= 10) {
                                        $stockClass = 'stock-low';
                                    } else {
                                        $stockClass = 'stock-available';
                                    }
                                @endphp
                                <span class="stock-badge {{ $stockClass }}">
                                    @if($product->stock <= 0)
                                        Out of Stock
                                    @elseif($product->stock <= 10)
                                        Low Stock ({{ $product->stock }})
                                    @else
                                        In Stock ({{ $product->stock }})
                                    @endif
                                </span>
                            </label>
                            <input type="number" 
                                   id="stock" 
                                   name="stock" 
                                   class="form-control @error('stock') is-invalid @enderror"
                                   value="{{ old('stock', $product->stock) }}" 
                                   min="0" 
                                   step="1"
                                   placeholder="100"
                                   required>
                            @error('stock')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                            <div class="form-help">Available inventory quantity</div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="category" class="form-label">
                            Category <span class="required">*</span>
                        </label>
                        <select id="category" 
                                name="category_id" 
                                class="form-control @error('category_id') is-invalid @enderror"
                                required>
                            <option value="">Select a category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" 
                                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <div class="form-help">Choose the appropriate product category</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Product Image
                            <span class="required">*</span>
                        </label>
                        
                        <div class="product-image-preview" id="image-preview-container">
                            <div class="image-preview-item">
                                <img id="product-image-preview"
                                     src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/120x120?text=No+Image' }}"
                                     alt="Current Product Image">
                                
                                <div class="image-overlay">
                                    <button type="button" class="image-change-btn" onclick="document.getElementById('image-input').click()">
                                        <i class="fas fa-exchange-alt"></i>
                                    </button>
                                    <button type="button" class="image-remove-btn" onclick="removeImage()">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Hidden field to track current image path -->
                        <input type="hidden" name="current_image" value="{{ $product->image }}">
                        <!-- Hidden field to indicate if image should be removed -->
                        <input type="hidden" name="remove_image" id="remove-image-flag" value="0">
                        
                        <!-- File input for image upload -->
                        <input type="file" 
                               id="image-input" 
                               name="image"
                               accept="image/*" 
                               style="display:none" 
                               onchange="previewImage(this)">
                        
                        <div class="form-help">
                            Upload a new product image (JPEG, PNG, JPG up to 2MB).
                            Click the exchange icon to change, or remove icon to delete.
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> 
                            Update Product
                        </button>
                        <button type="reset" class="btn btn-secondary" onclick="resetForm()">
                            <i class="fas fa-redo"></i> 
                            Reset Form
                        </button>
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
            console.log('DOM loaded, initializing form...');
            
            // Store initial form values for reset functionality
            const initialFormValues = {
                name: document.getElementById('name').value,
                price: document.getElementById('price').value,
                stock: document.getElementById('stock').value,
                category: document.getElementById('category').value,
                description: document.getElementById('description').innerHTML,
                image: document.getElementById('product-image-preview').src
            };
            
            // Rich text editor functionality
            const editor = document.getElementById('description');
            const hiddenTextarea = document.getElementById('description-hidden');
            const toolbarButtons = document.querySelectorAll('.editor-btn');
            
            // Sync editor content with hidden textarea
            function syncEditorContent() {
                if (editor && hiddenTextarea) {
                    hiddenTextarea.value = editor.innerHTML;
                    console.log('Editor content synced to hidden textarea');
                }
            }
            
            // Initialize editor sync
            if (editor && hiddenTextarea) {
                editor.addEventListener('input', syncEditorContent);
                editor.addEventListener('blur', syncEditorContent);
                
                // Set initial content
                if (editor.innerHTML.trim() === '') {
                    editor.innerHTML = '<em style="color: var(--gray);">Describe the product features, specifications, and benefits...</em>';
                }
                syncEditorContent();
            }
            
            // Toolbar button functionality
            toolbarButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const command = this.dataset.command;
                    
                    if (command === 'createLink') {
                        const url = prompt('Enter URL:');
                        if (url) {
                            document.execCommand('createLink', false, url);
                        }
                    } else {
                        document.execCommand(command, false, null);
                    }
                    
                    if (editor) editor.focus();
                    syncEditorContent();
                });
            });

            // Preview image when file is selected
            window.previewImage = function(input) {
                if (input.files && input.files[0]) {
                    const file = input.files[0];
                    const reader = new FileReader();
                    
                    // Validate file size (2MB max)
                    if (file.size > 2 * 1024 * 1024) {
                        alert('Image size should be less than 2MB');
                        input.value = '';
                        return;
                    }
                    
                    // Validate file type
                    const validTypes = ['image/jpeg', 'image/png', 'image/jpg'];
                    if (!validTypes.includes(file.type)) {
                        alert('Please select a valid image file (JPEG, PNG, JPG)');
                        input.value = '';
                        return;
                    }
                    
                    reader.onload = function(e) {
                        // Update preview image
                        document.getElementById('product-image-preview').src = e.target.result;
                        
                        // Reset remove image flag
                        document.getElementById('remove-image-flag').value = 0;
                        
                        console.log('New image preview loaded');
                    };
                    
                    reader.readAsDataURL(input.files[0]);
                }
            };

            // Remove image functionality
            window.removeImage = function() {
                if (confirm('Are you sure you want to remove this image?')) {
                    // Set placeholder image
                    document.getElementById('product-image-preview').src = 
                        'https://via.placeholder.com/120x120?text=No+Image';
                    
                    // Clear file input
                    document.getElementById('image-input').value = '';
                    
                    // Set remove flag to 1
                    document.getElementById('remove-image-flag').value = 1;
                    
                    console.log('Image removed, flag set to 1');
                }
            };

            // Reset form functionality
            window.resetForm = function() {
                if (confirm('Are you sure you want to reset all changes?')) {
                    // Reset form fields
                    document.getElementById('name').value = initialFormValues.name;
                    document.getElementById('price').value = initialFormValues.price;
                    document.getElementById('stock').value = initialFormValues.stock;
                    document.getElementById('category').value = initialFormValues.category;
                    
                    // Reset editor
                    if (editor) {
                        editor.innerHTML = initialFormValues.description;
                        syncEditorContent();
                    }
                    
                    // Reset image
                    document.getElementById('product-image-preview').src = initialFormValues.image;
                    document.getElementById('image-input').value = '';
                    document.getElementById('remove-image-flag').value = 0;
                    
                    // Clear validation errors
                    document.querySelectorAll('.is-invalid').forEach(el => {
                        el.classList.remove('is-invalid');
                    });
                    
                    console.log('Form reset to initial values');
                }
            };
            
            // Price formatting
            const priceInput = document.getElementById('price');
            if (priceInput) {
                priceInput.addEventListener('blur', function() {
                    let value = parseFloat(this.value);
                    if (!isNaN(value)) {
                        this.value = value.toFixed(2);
                    }
                });
            }
            
            // Stock validation
            const stockInput = document.getElementById('stock');
            if (stockInput) {
                stockInput.addEventListener('input', function() {
                    if (this.value < 0) {
                        this.value = 0;
                    }
                });
            }
            
            // Form validation before submission
            const form = document.querySelector('form');
            if (form) {
                form.addEventListener('submit', function(e) {
                    // Sync editor content one more time before submit
                    syncEditorContent();
                    
                    // Validate required fields
                    const name = document.getElementById('name').value.trim();
                    const price = parseFloat(document.getElementById('price').value);
                    const stock = parseInt(document.getElementById('stock').value);
                    const category = document.getElementById('category').value;
                    
                    let isValid = true;
                    
                    // Validate name
                    if (name.length < 5 || name.length > 200) {
                        isValid = false;
                        alert('Product name must be between 5 and 200 characters.');
                    }
                    
                    // Validate price
                    if (isNaN(price) || price <= 0) {
                        isValid = false;
                        alert('Please enter a valid price greater than 0.');
                    }
                    
                    // Validate stock
                    if (isNaN(stock) || stock < 0) {
                        isValid = false;
                        alert('Please enter a valid stock quantity.');
                    }
                    
                    // Validate category
                    if (!category) {
                        isValid = false;
                        alert('Please select a product category.');
                    }
                    
                    if (!isValid) {
                        e.preventDefault();
                        return false;
                    }
                    
                    // Show loading indicator
                    const submitBtn = form.querySelector('button[type="submit"]');
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
                    submitBtn.disabled = true;
                    
                    console.log('Form submitted successfully');
                    return true;
                });
            }
            
            console.log('Form initialization complete');
        });
    </script>
</body>
</html>