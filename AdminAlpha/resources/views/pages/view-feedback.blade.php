@extends('layouts.master')

@section('title', 'View Feedback')

@section('top-bar')
<div class="top-bar">
    <div class="menu-toggle" id="menuToggle">
        <i class="fas fa-bars"></i>
    </div>
    
    <div class="page-title">
        <h1>View Feedback</h1>
        <p>View customer feedback and reviews.</p>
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
<div id="view-feedback" class="page">
    <div class="page-content">
        <h2>View Feedback</h2>
        <p class="page-description">View customer feedback, reviews, and ratings for products.</p>
        
        <div class="stats-grid">
            
            
            <div class="stat-card">
                <div class="stat-value">{{ $todayReviews }}</div>
                <div class="stat-label">Todays Reviews</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $totalReviews }}</div>
                <div class="stat-label">Total Reviews</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $newThisWeek }}</div>
                <div class="stat-label">New This Week</div>
            </div>
           
        </div>
        
      <div class="feedback-list">

    @forelse($reviews as $review)
        <div class="feedback-item">

            <div class="feedback-header">
                <div class="feedback-user">
                    <div class="user-avatar-small">
                        {{ strtoupper(substr($review->reviewer_name, 0, 1)) }}
                    </div>

                    <div>
                        <h4>{{ $review->reviewer_name }}</h4>

                        <div class="feedback-rating">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $review->overall_rating)
                                    <i class="fas fa-star"></i>
                                @else
                                    <i class="far fa-star"></i>
                                @endif
                            @endfor
                        </div>
                    </div>
                </div>

                <div class="feedback-time">
                    {{ $review->created_at->diffForHumans() }}
                </div>
            </div>

            <div class="feedback-content">
                <p>{{ $review->review_text }}</p>
            </div>

            <div class="feedback-product">
                <strong>Product:</strong>
                {{ $review->product->name ?? 'Product Deleted' }}
            </div>

            <div class="action-buttons">
                <form action="{{ route('admin.review.delete', $review->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn-icon delete">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>

        </div>
    @empty
        <p>No feedback found.</p>
    @endforelse

</div>

            
       
@endsection