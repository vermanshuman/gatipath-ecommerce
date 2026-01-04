@extends('frontEnd.layouts.master') 
@section('title', $package->name ?? 'Package Details')
@push('css')
<style>
    .package-detail-section {
        background: #fff;
        padding: 40px 0;
        min-height: 100vh;
    }
    
    .package-detail-container {
        max-width: 1400px;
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
    
    /* Package Header Section */
    .package-header {
        margin-bottom: 50px;
        text-align: center;
        padding: 30px 0;
    }
    
    .package-title {
        font-size: 42px;
        font-weight: 700;
        color: #333;
        margin-bottom: 20px;
        line-height: 1.2;
    }
    
    .package-description {
        font-size: 18px;
        color: #666;
        line-height: 1.8;
        max-width: 800px;
        margin: 0 auto;
    }
    
    /* Books Grid Section */
    .books-section {
        margin-top: 50px;
    }
    
    .books-section-title {
        font-size: 32px;
        font-weight: 600;
        color: #333;
        margin-bottom: 40px;
        text-align: center;
        position: relative;
        padding-bottom: 15px;
    }
    
    .books-section-title:after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 3px;
        background: #dc3545;
        border-radius: 2px;
    }
    
    .books-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 30px;
        margin-top: 30px;
    }
    
    .book-card {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
    }
    
    .book-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    
    .book-cover {
        width: 100%;
        height: 320px;
        object-fit: cover;
        background: #f5f5f5;
        display: block;
    }
    
    .book-info {
        padding: 20px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    
    .book-title {
        font-size: 18px;
        font-weight: 600;
        color: #333;
        margin-bottom: 10px;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 50px;
    }
    
    .book-author {
        font-size: 14px;
        color: #666;
        margin-bottom: 15px;
        font-style: italic;
    }
    
    .view-book-btn {
        background: #dc3545;
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 6px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
        text-decoration: none;
        display: block;
        margin-top: auto;
    }
    
    .view-book-btn:hover {
        background: #c82333;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
        color: white;
        text-decoration: none;
    }
    
    .no-books-message {
        text-align: center;
        padding: 60px 20px;
        color: #666;
        font-size: 18px;
        background: #f8f9fa;
        border-radius: 12px;
        margin-top: 30px;
    }
    
    /* Responsive Design */
    @media (max-width: 1024px) {
        .books-grid {
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 25px;
        }
    }
    
    @media (max-width: 768px) {
        .package-detail-section {
            padding: 20px 0;
        }
        
        .package-title {
            font-size: 32px;
        }
        
        .package-description {
            font-size: 16px;
        }
        
        .books-section-title {
            font-size: 26px;
        }
        
        .books-grid {
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 20px;
        }
        
        .book-cover {
            height: 240px;
        }
        
        .book-info {
            padding: 15px;
        }
        
        .book-title {
            font-size: 16px;
            min-height: 44px;
        }
        
        .book-author {
            font-size: 13px;
        }
        
        .view-book-btn {
            padding: 10px 16px;
            font-size: 14px;
        }
    }
    
    @media (max-width: 480px) {
        .package-title {
            font-size: 26px;
            margin-bottom: 15px;
        }
        
        .package-description {
            font-size: 15px;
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
            min-height: 40px;
        }
        
        .book-author {
            font-size: 12px;
            margin-bottom: 10px;
        }
        
        .view-book-btn {
            padding: 8px 12px;
            font-size: 13px;
        }
    }
</style>
@endpush 
@section('content')
<section class="package-detail-section">
    <div class="package-detail-container">
        <!-- Breadcrumb -->
        <div class="breadcrumb-nav">
            <a href="{{ route('home') }}">Home</a> / 
            <a href="{{ route('packages') }}">Packages</a> / 
            <span>{{ $package->name }}</span>
        </div>

        <!-- Package Header Section -->
        <div class="package-header">
            <h1 class="package-title">{{ $package->name }}</h1>
            @if(isset($package->description) && $package->description)
                <p class="package-description">{{ $package->description }}</p>
            @elseif(isset($package->short_description) && $package->short_description)
                <p class="package-description">{{ $package->short_description }}</p>
            @endif
        </div>

        <!-- Books Grid Section -->
        <div class="books-section">
            <h2 class="books-section-title">Books in This Package</h2>
            
            @if(isset($package->products) && $package->products->count() > 0)
                <div class="books-grid">
                    @foreach($package->products as $book)
                        <div class="book-card">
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
                                <a href="{{ route('book.detail', $book->slug) }}?package={{ $package->slug }}" class="view-book-btn">
                                    View Book
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="no-books-message">
                    <p>No books available in this package at the moment.</p>
                </div>
            @endif
        </div>
    </div>
</section>

@endsection
@push('script')
<script>
    // Optional: Add smooth scroll behavior for better UX
    document.querySelectorAll('.view-book-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            // The link will handle navigation naturally
            // This is just for any additional tracking if needed
        });
    });
</script>
@endpush