@extends('frontEnd.layouts.master')
@section('title', $writer ?? 'Writer Details')
@push('css')
<style>
    .writer-detail-section {
        background: #fff;
        padding: 40px 0;
        min-height: 100vh;
    }
    
    .writer-detail-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }
    
    /* Breadcrumb */
    .breadcrumb-nav {
        margin-bottom: 30px;
        font-size: 14px;
        color: #666;
    }
    
    .breadcrumb-nav a {
        color: #dc3545;
        text-decoration: none;
    }
    
    .breadcrumb-nav a:hover {
        text-decoration: underline;
    }
    
    /* Writer Header Section */
    .writer-header {
        display: flex;
        align-items: center;
        gap: 40px;
        margin-bottom: 50px;
        padding-bottom: 30px;
        border-bottom: 2px solid #e0e0e0;
    }
    
    .writer-avatar-large {
        width: 200px;
        height: 200px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid #dc3545;
        background: #f5f5f5;
        flex-shrink: 0;
    }
    
    .writer-info {
        flex: 1;
    }
    
    .writer-name-large {
        font-size: 42px;
        font-weight: 700;
        color: #333;
        margin-bottom: 10px;
        line-height: 1.3;
    }
    
    .writer-book-count {
        font-size: 18px;
        color: #666;
        margin-top: 10px;
    }
    
    /* Books Section */
    .books-section {
        margin-top: 40px;
    }
    
    .section-title {
        font-size: 28px;
        font-weight: 600;
        color: #333;
        margin-bottom: 30px;
        position: relative;
        padding-bottom: 15px;
    }
    
    .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 60px;
        height: 3px;
        background: #dc3545;
        border-radius: 2px;
    }
    
    .books-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 25px;
        margin-top: 30px;
    }
    
    .book-card {
        background: #fff;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        text-decoration: none;
        color: inherit;
        display: flex;
        flex-direction: column;
    }
    
    .book-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        text-decoration: none;
        color: inherit;
    }
    
    .book-cover {
        width: 100%;
        height: 280px;
        object-fit: cover;
        background: #f5f5f5;
        display: block;
    }
    
    .book-info {
        padding: 15px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    
    .book-title {
        font-size: 16px;
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        flex: 1;
    }
    
    .book-author {
        font-size: 13px;
        color: #666;
        font-style: italic;
        margin-bottom: 10px;
    }
    
    .book-price {
        font-size: 18px;
        font-weight: 700;
        color: #dc3545;
        margin-top: auto;
    }
    
    .book-price-old {
        font-size: 14px;
        color: #999;
        text-decoration: line-through;
        margin-left: 8px;
    }
    
    .no-books-message {
        text-align: center;
        padding: 60px 20px;
        color: #666;
        font-size: 18px;
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .writer-header {
            flex-direction: column;
            text-align: center;
            gap: 25px;
        }
        
        .writer-avatar-large {
            width: 150px;
            height: 150px;
        }
        
        .writer-name-large {
            font-size: 32px;
        }
        
        .writer-detail-section {
            padding: 20px 0;
        }
        
        .section-title {
            font-size: 24px;
        }
        
        .books-grid {
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 20px;
        }
        
        .book-cover {
            height: 220px;
        }
    }
    
    @media (max-width: 480px) {
        .writer-name-large {
            font-size: 24px;
        }
        
        .books-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        
        .book-cover {
            height: 200px;
        }
        
        .book-title {
            font-size: 14px;
        }
    }
</style>
@endpush

@section('content')
<section class="writer-detail-section">
    <div class="writer-detail-container">
        <!-- Breadcrumb -->
        <div class="breadcrumb-nav">
            <a href="{{ route('home') }}">Home</a> / 
            <a href="{{ route('writer') }}">Writers</a> / 
            <span>{{ $writer }}</span>
        </div>

        <!-- Writer Header -->
        <div class="writer-header">
            <img 
                src="{{ asset('public/frontEnd/images/user_low.png') }}" 
                alt="{{ $writer }}"
                class="writer-avatar-large"
                onerror="this.src='{{ asset('public/frontEnd/images/user_low.png') }}'"
            >
            <div class="writer-info">
                <h1 class="writer-name-large">{{ $writer }}</h1>
                <div class="writer-book-count">
                    {{ $products->count() }} {{ $products->count() == 1 ? 'Book' : 'Books' }} Available
                </div>
            </div>
        </div>

        <!-- Books Section -->
        <div class="books-section">
            <h2 class="section-title">Books by {{ $writer }}</h2>
            
            @if($products->count() > 0)
                <div class="books-grid">
                    @foreach($products as $book)
                        <a href="{{ route('book.detail', $book->slug) }}" class="book-card">
                            <img 
                                src="{{ asset($book->image ? $book->image->image : '') }}" 
                                alt="{{ $book->name }}"
                                class="book-cover"
                                onerror="this.src='{{ asset('public/frontEnd/images/default-book.jpg') }}'"
                            >
                            <div class="book-info">
                                <h3 class="book-title">{{ $book->name }}</h3>
                                @if($book->writer)
                                    <p class="book-author">By {{ $book->writer }}</p>
                                @endif
                                <div class="book-price">
                                    ৳{{ number_format($book->new_price, 0) }}
                                    @if($book->old_price && $book->old_price > $book->new_price)
                                        <span class="book-price-old">৳{{ number_format($book->old_price, 0) }}</span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="no-books-message">
                    <p>No books available by this writer at the moment.</p>
                </div>
            @endif
        </div>
    </div>
</section>

@endsection

@push('script')
<script>
    // Optional: Add any additional interactions if needed
</script>
@endpush

