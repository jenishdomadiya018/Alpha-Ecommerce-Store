@extends('layouts.master')

@section('title', 'Manage Product')

@section('top-bar')
<div class="top-bar">
    <div class="menu-toggle" id="menuToggle">
        <i class="fas fa-bars"></i>
    </div>
    
    <div class="page-title">
        <h1>Manage Product</h1>
        <p>Manage your product inventory and listings.</p>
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
<div id="manage-product" class="page">
    <div class="page-content">
        <h2>Manage Products</h2>
        <p class="page-description">Add, update, or remove  products in your inventory.</p>

        <div class="action-buttons" style="margin-bottom: 25px;">
            <a href="{{ route('add-product') }}" style="text-decoration: none;" class="btn btn-primary">
                <i class="fas fa-plus"></i>
                <span>Add Products</span>
            </a>
        </div>

        {{-- Search Box --}}
        <div class="form-group" style="margin-bottom: 25px; max-width: 400px;">
            <input type="text" 
                   id="searchInput" 
                   class="form-control" 
                   placeholder="Search products..."
                   value="{{ request()->get('q', '') }}">
        </div>

        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="productsTableBody">
                    @foreach($products as $product)
                    <tr id="product-row-{{ $product->id }}">
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category->name ?? '-' }}</td>
                        <td>₹{{ $product->price }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            <div class="action-buttons">
                                 <a href="{{ route('edit-product', $product->id) }}" class="btn-icon edit">
                                 <i class="fas fa-edit"></i>
                                    </a>
                                <button class="btn-icon delete" onclick="deleteProduct({{ $product->id }})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection


<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    let searchTimeout;
    
    // Search functionality
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const query = this.value.trim();
        
        if (query.length === 0) {
            // If search is cleared, reload the page to show all products
            window.location.href = "{{ route('manage-product') }}";
            return;
        }
        
        searchTimeout = setTimeout(() => {
            searchProducts(query);
        }, 500);
    });
    
    // If there's already a search query in URL, trigger search
    const urlParams = new URLSearchParams(window.location.search);
    const searchQuery = urlParams.get('q');
    if (searchQuery) {
        searchInput.value = searchQuery;
        searchProducts(searchQuery);
    }
});

// Search products using API
async function searchProducts(query) {
    try {
        // Show loading (optional)
        const tableBody = document.getElementById('productsTableBody');
        tableBody.innerHTML = '<tr><td colspan="6" style="text-align: center;">Searching...</td></tr>';
        
        const response = await fetch(`/api/products/admin/search?q=${encodeURIComponent(query)}`);
        const result = await response.json();
        
        if (result.status && result.data) {
            updateTableWithResults(result.data);
        } else {
            tableBody.innerHTML = '<tr><td colspan="6" style="text-align: center;">No products found</td></tr>';
        }
    } catch (error) {
        console.error('Search error:', error);
        const tableBody = document.getElementById('productsTableBody');
        tableBody.innerHTML = '<tr><td colspan="6" style="text-align: center; color: red;">Error loading search results</td></tr>';
    }
}

// Update table with search results
function updateTableWithResults(products) {
    const tableBody = document.getElementById('productsTableBody');
    
    if (products.length === 0) {
        tableBody.innerHTML = '<tr><td colspan="6" style="text-align: center;">No products found</td></tr>';
        return;
    }
    
    let html = '';
    products.forEach(product => {
        html += `
        <tr id="product-row-${product.id}">
            <td>${product.id}</td>
            <td>${product.name}</td>
            <td>${product.category?.name || '-'}</td>
            <td>₹${product.price}</td>
            <td>${product.stock}</td>
            <td>
                <div class="action-buttons">
                    <button class="btn-icon edit" onclick="editProduct(${product.id})">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn-icon delete" onclick="deleteProduct(${product.id})">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </td>
        </tr>
        `;
    });
    
    tableBody.innerHTML = html;
}

// Delete product
async function deleteProduct(productId) {
    // Get product name from table row
    const row = document.getElementById(`product-row-${productId}`);
    const productName = row ? row.cells[1].textContent : 'this product';
    
    // Simple confirmation
    if (!confirm(`Are you sure you want to delete "${productName}"?`)) {
        return;
    }
    
    try {
        const response = await fetch(`/api/products/${productId}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });
        
        const result = await response.json();
        
        if (response.ok && result.status) {
            // Remove the row from table
            const row = document.getElementById(`product-row-${productId}`);
            if (row) {
                row.remove();
            }
            
            // Show success message
            alert('Product deleted successfully');
        } else {
            alert(result.message || 'Failed to delete product');
        }
    } catch (error) {
        console.error('Delete error:', error);
        alert('Error deleting product');
    }
}

// Edit product (placeholder function)
function editProduct(productId) {
    // Redirect to edit page or show edit modal
    window.location.href = `/products/${productId}/edit`;
}
</script>
