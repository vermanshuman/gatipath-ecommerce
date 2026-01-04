@extends('frontEnd.layouts.master') 
@section('title','Writers Profile')
@push('css')
<style>
    .writers-section {
        background: #fff;
        padding: 40px 0;
    }
    .section-header {
        background: #dc3545;
        color: white;
        padding: 10px 35px;
        border-radius: 25px;
        text-align: center;
        margin-bottom: 40px;
        display: inline-block;
        font-size: 18px;
        font-weight: 500;
    }
    .header-wrapper {
        text-align: center;
        margin-bottom: 30px;
    }
    .writers-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 20px;
        max-width: 1400px;
        margin: 0 auto 40px;
        padding: 0 20px;
    }
    .writer-card {
        text-align: center;
        cursor: pointer;
        transition: transform 0.3s;
        text-decoration: none;
        color: inherit;
        display: block;
    }
    .writer-card:hover {
        transform: translateY(-5px);
        text-decoration: none;
        color: inherit;
    }
    .writer-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #ddd;
        margin-bottom: 12px;
        background: #4a5568;
    }
    .writer-name {
        font-size: 13px;
        color: #333;
        font-weight: 500;
        line-height: 1.4;
    }
    
    /* Pagination */
    .pagination-wrapper {
        text-align: center;
        margin: 30px 0;
    }
    .pagination {
        display: inline-flex;
        list-style: none;
        padding: 0;
        margin: 0;
        gap: 5px;
    }
    .pagination li {
        display: inline-block;
    }
    .pagination a,
    .pagination span {
        display: block;
        padding: 8px 12px;
        text-decoration: none;
        color: #333;
        border: 1px solid #ddd;
        border-radius: 3px;
        font-size: 14px;
        transition: all 0.3s;
    }
    .pagination a:hover {
        background: #dc3545;
        color: white;
        border-color: #dc3545;
    }
    .pagination .active span {
        background: #dc3545;
        color: white;
        border-color: #dc3545;
    }
    .pagination .disabled span {
        color: #ccc;
        cursor: not-allowed;
    }
    
    /* Related Books Section */
    .related-books-section {
        background: #f5f5f5;
        padding: 40px 0;
        margin-top: 40px;
    }
    .books-header {
        text-align: center;
        font-size: 22px;
        font-weight: 600;
        color: #dc3545;
        margin-bottom: 30px;
    }
    .books-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 20px;
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px;
    }
    .book-card {
        text-align: center;
        background: white;
        padding: 15px;
        border-radius: 5px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transition: transform 0.3s;
    }
    .book-card:hover {
        transform: translateY(-5px);
    }
    .book-cover {
        width: 100%;
        height: 220px;
        object-fit: cover;
        border-radius: 3px;
        margin-bottom: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }
    .book-title {
        font-size: 14px;
        font-weight: 600;
        color: #333;
        margin-bottom: 5px;
        line-height: 1.3;
        min-height: 40px;
    }
    .book-author {
        font-size: 12px;
        color: #666;
        margin-bottom: 8px;
    }
    .book-price {
        font-size: 15px;
        font-weight: 700;
        color: #dc3545;
    }
    .see-more-wrapper {
        text-align: center;
        margin-top: 30px;
    }
    .see-more-btn {
        background: #dc3545;
        color: white;
        padding: 10px 35px;
        border: none;
        border-radius: 25px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.3s;
    }
    .see-more-btn:hover {
        background: #c82333;
    }
    
    @media (max-width: 1200px) {
        .writers-grid {
            grid-template-columns: repeat(5, 1fr);
        }
    }
    
    @media (max-width: 768px) {
        .writers-grid {
            grid-template-columns: repeat(3, 1fr);
        }
        .writer-avatar {
            width: 100px;
            height: 100px;
        }
    }
</style>
@endpush 
@section('content')
<section class="writers-section">
    <div class="container">
        <div class="header-wrapper">
            <div class="section-header">Writers Profile</div>
        </div>

        <div class="writers-grid">
            @forelse($writers as $writerData)
                @php
                    $writerName = $writerData->writer;
                    // Create URL-friendly slug by replacing spaces with dashes and URL encoding
                    $writerSlug = urlencode(str_replace(' ', '-', trim($writerName)));
                @endphp
                <a href="{{ route('writer.detail', $writerSlug) }}" class="writer-card">
                    <img src="{{asset('public/frontEnd/images/user_low.png')}}" alt="{{ $writerName }}" class="writer-avatar" onerror="this.src='{{ asset('public/frontEnd/images/user_low.png') }}'">
                    <div class="writer-name">{{ $writerName }}</div>
                </a>
            @empty
                <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #666;">
                    <p>No writers available at the moment.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>


@endsection
@push('script')
<script>
    // Add any interactive features if needed
</script>
@endpush