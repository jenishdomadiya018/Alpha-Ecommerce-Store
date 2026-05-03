@extends('layouts.master')

@section('title', 'Manage Category')

@section('top-bar')
<div class="top-bar">
    <div class="menu-toggle" id="menuToggle">
        <i class="fas fa-bars"></i>
    </div>
    
    <div class="page-title">
        <h1>Manage Category</h1>
        <p>Add, update, or remove product categories.</p>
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



<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.delete').forEach(button => {
        button.addEventListener('click', function () {

            let categoryId = this.getAttribute('data-id');

            if (!confirm('Are you sure you want to delete this category?')) {
                return;
            }

            fetch(`http://127.0.0.1:8000/api/categories/${categoryId}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    
                    // agar Sanctum / token use kar rahe ho
                    // 'Authorization': 'Bearer YOUR_TOKEN_HERE'
                }
            })
            .then(response => response.json())
            .then(data => {
                alert(data.message ?? 'Category deleted successfully');
                location.reload(); // page refresh
            })
            .catch(error => {
                console.error(error);
                alert('Something went wrong');
            });
        });
    });

});
</script>  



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
<div id="manage-category" class="page">
    <div class="page-content">
        <h2>Manage Categories</h2>
        <p class="page-description">Add, update, or remove  product categories for your store.</p>
        
        <div class="action-buttons" style="margin-bottom: 25px;">
    <a href="{{ route('add-category') }}" style="text-decoration: none;" class="btn btn-primary">
         <i class="fas fa-plus"></i> 
        <span>Add Category</span>
    </a>


        </div>
        
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Category Name</th>
                                           
                        <th>Last Updated</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                     @foreach($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>{{ $category->name }}</td>
                        
                    
                        <td>{{ $category->updated_at->format('d-m-Y H:i') }}</td>
                        <td>
                            <div class="action-buttons">
                               <a href="{{ route('edit-category', $category->id) }}" class="btn-icon edit">
                                 <i class="fas fa-edit"></i>
                                    </a>
                               <button class="btn-icon delete" data-id="{{ $category->id }}">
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