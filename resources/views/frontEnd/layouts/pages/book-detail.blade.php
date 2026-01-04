@extends('frontEnd.layouts.master')
@section('title', $book->name ?? 'Book Details')
@push('css')
<style>
    .book-detail-section {
        background: #fff;
        padding: 40px 0;
        min-height: 100vh;
    }
    
    .book-detail-container {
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
    
    .back-to-package {
        display: inline-block;
        margin-bottom: 20px;
        color: #dc3545;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s;
    }
    
    .back-to-package:hover {
        color: #c82333;
        text-decoration: underline;
    }
    
    .back-to-package::before {
        content: '← ';
        margin-right: 5px;
    }
    
    /* Main Two-Column Layout */
    .book-detail-main {
        display: grid;
        grid-template-columns: 1fr 1.5fr;
        gap: 50px;
        margin-bottom: 60px;
    }
    
    /* Left Column - Book Cover */
    .book-cover-section {
        position: sticky;
        top: 20px;
        height: fit-content;
    }
    
    .book-cover-image {
        width: 100%;
        max-width: 400px;
        height: auto;
        border-radius: 8px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.15);
        background: #f5f5f5;
        display: block;
        margin: 0 auto;
    }
    
    /* Right Column - Book Info */
    .book-info-section {
        display: flex;
        flex-direction: column;
        gap: 25px;
    }
    
    .book-title {
        font-size: 36px;
        font-weight: 700;
        color: #333;
        line-height: 1.3;
        margin: 0;
    }
    
    .book-author {
        font-size: 20px;
        color: #666;
        font-style: italic;
        margin: 0;
    }
    
    .book-description {
        font-size: 16px;
        color: #555;
        line-height: 1.8;
        margin: 0;
    }
    
    .book-metadata {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        margin-top: 10px;
    }
    
    .metadata-item {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    
    .metadata-label {
        font-size: 12px;
        color: #999;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
    }
    
    .metadata-value {
        font-size: 16px;
        color: #333;
        font-weight: 500;
    }
    
    /* Secondary Section */
    .book-secondary-section {
        margin-top: 60px;
        padding-top: 40px;
        border-top: 2px solid #e0e0e0;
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
    
    .related-books-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 25px;
        margin-top: 30px;
    }
    
    .related-book-card {
        background: #fff;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        text-decoration: none;
        color: inherit;
    }
    
    .related-book-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        text-decoration: none;
        color: inherit;
    }
    
    .related-book-cover {
        width: 100%;
        height: 280px;
        object-fit: cover;
        background: #f5f5f5;
        display: block;
    }
    
    .related-book-info {
        padding: 15px;
    }
    
    .related-book-title {
        font-size: 16px;
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .related-book-author {
        font-size: 13px;
        color: #666;
        font-style: italic;
    }
    
    /* Responsive Design */
    @media (max-width: 968px) {
        .book-detail-main {
            grid-template-columns: 1fr;
            gap: 40px;
        }
        
        .book-cover-section {
            position: static;
        }
        
        .book-cover-image {
            max-width: 300px;
        }
        
        .book-metadata {
            grid-template-columns: 1fr;
        }
    }
    
    @media (max-width: 768px) {
        .book-detail-section {
            padding: 20px 0;
        }
        
        .book-title {
            font-size: 28px;
        }
        
        .book-author {
            font-size: 18px;
        }
        
        .book-description {
            font-size: 15px;
        }
        
        .section-title {
            font-size: 24px;
        }
        
        .related-books-grid {
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 20px;
        }
        
        .related-book-cover {
            height: 220px;
        }
    }
    
    @media (max-width: 480px) {
        .book-title {
            font-size: 24px;
        }
        
        .book-author {
            font-size: 16px;
        }
        
        .related-books-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        
        .related-book-cover {
            height: 200px;
        }
    }
</style>
@endpush

@section('content')
<section class="book-detail-section">
    <div class="book-detail-container">
        <!-- Breadcrumb -->
        <div class="breadcrumb-nav">
            <a href="{{ route('home') }}">Home</a> / 
            @if(isset($package) && $package)
                <a href="{{ route('packages') }}">Packages</a> / 
                <a href="{{ route('package.detail', $package->slug) }}">{{ $package->name }}</a> / 
            @else
                <a href="{{ route('packages') }}">Packages</a> / 
            @endif
            <span>{{ $book->name ?? 'Book Details' }}</span>
        </div>

        <!-- Back to Package Link (Optional) -->
        @if(isset($package) && $package)
        <a href="{{ route('package.detail', $package->slug) }}" class="back-to-package">
            Back to Package
        </a>
        @endif

        <!-- Main Two-Column Layout -->
        <div class="book-detail-main">
            <!-- Left Column - Book Cover -->
            <div class="book-cover-section">
                <img 
                    src="{{ asset($book->image ? $book->image->image : '') }}" 
                    alt="{{ $book->name }}"
                    class="book-cover-image"
                    onerror="this.src='{{ asset('public/frontEnd/images/default-book.jpg') }}'"
                >
            </div>

            <!-- Right Column - Book Info -->
            <div class="book-info-section">
                <h1 class="book-title">{{ $book->name }}</h1>
                
                @if($book->writer)
                    <p class="book-author">By {{ $book->writer }}</p>
                @endif

                @if($book->description)
                    <div class="book-description">
                        {!! nl2br(e($book->description)) !!}
                    </div>
                @endif

                <!-- Metadata -->
                <div class="book-metadata">
                    @if($book->product_code)
                    <div class="metadata-item">
                        <span class="metadata-label">ISBN / Product Code</span>
                        <span class="metadata-value">{{ $book->product_code }}</span>
                    </div>
                    @endif

                    @if($book->pages)
                    <div class="metadata-item">
                        <span class="metadata-label">Pages</span>
                        <span class="metadata-value">{{ $book->pages }} pages</span>
                    </div>
                    @endif

                    @if($book->category && $book->category->name)
                    <div class="metadata-item">
                        <span class="metadata-label">Category</span>
                        <span class="metadata-value">{{ $book->category->name }}</span>
                    </div>
                    @endif

                    @if($book->brand && $book->brand->name)
                    <div class="metadata-item">
                        <span class="metadata-label">Publisher</span>
                        <span class="metadata-value">{{ $book->brand->name }}</span>
                    </div>
                    @endif

                    @if($book->vasha)
                    <div class="metadata-item">
                        <span class="metadata-label">Language</span>
                        <span class="metadata-value">{{ $book->vasha }}</span>
                    </div>
                    @endif

                    @if($book->stock !== null)
                    <div class="metadata-item">
                        <span class="metadata-label">Availability</span>
                        <span class="metadata-value">{{ $book->stock > 0 ? 'In Stock' : 'Out of Stock' }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Secondary Section - Additional Details or Related Books -->
        <div class="book-secondary-section">
            <h2 class="section-title">Related Books</h2>
            
            @if(isset($relatedBooks) && $relatedBooks->count() > 0)
                <div class="related-books-grid">
                    @foreach($relatedBooks as $relatedBook)
                        <a href="{{ route('product', $relatedBook->slug) }}" class="related-book-card">
                            <img 
                                src="{{ asset($relatedBook->image ? $relatedBook->image->image : '') }}" 
                                alt="{{ $relatedBook->name }}"
                                class="related-book-cover"
                                onerror="this.src='{{ asset('public/frontEnd/images/default-book.jpg') }}'"
                            >
                            <div class="related-book-info">
                                <h3 class="related-book-title">{{ $relatedBook->name }}</h3>
                                @if($relatedBook->writer)
                                    <p class="related-book-author">By {{ $relatedBook->writer }}</p>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <p style="color: #666; text-align: center; padding: 40px 0;">No related books available at the moment.</p>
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

