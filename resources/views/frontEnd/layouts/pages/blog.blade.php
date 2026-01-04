@extends('frontEnd.layouts.master') 
@section('title','Our Articles')
@push('css')
<style>
    .articles-section {
        background: #fff;
        padding: 40px 0;
        min-height: 100vh;
    }
    .articles-header {
        background: #dc3545;
        color: white;
        padding: 10px 35px;
        border-radius: 5px;
        text-align: center;
        margin-bottom: 40px;
        display: inline-block;
        font-size: 16px;
        font-weight: 500;
    }
    .header-wrapper {
        text-align: center;
        margin-bottom: 30px;
    }
    .articles-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px;
    }
    .article-card {
        background: white;
        border-radius: 0;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .article-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 16px rgba(0,0,0,0.15);
    }
    .article-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        background: #e9ecef;
    }
    .article-content {
        padding: 20px;
    }
    .article-meta {
        display: flex;
        flex-direction: column;
        gap: 5px;
        margin-bottom: 15px;
        font-size: 12px;
        color: #666;
    }
    .article-author {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 12px;
        color: #666;
        text-transform: uppercase;
    }
    .article-author i {
        color: #dc3545;
    }
    .article-reads {
        font-size: 12px;
        color: #666;
    }
    .article-excerpt {
        font-size: 13px;
        color: #999;
        line-height: 1.6;
        margin-bottom: 20px;
        min-height: 40px;
    }
    .read-more-btn {
        background: #dc3545;
        color: white;
        padding: 8px 25px;
        border: none;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.3s;
        text-decoration: none;
        display: inline-block;
    }
    .read-more-btn:hover {
        background: #c82333;
    }
    .btn-wrapper {
        text-align: center;
    }
    
    @media (max-width: 1024px) {
        .articles-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    
    @media (max-width: 768px) {
        .articles-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush 
@section('content')
<section class="articles-section">
    <div class="container">
        <div class="header-wrapper">
            <div class="articles-header">Our Articles</div>
        </div>

        <div class="articles-grid">
            <!-- Article Card 1 -->
            <div class="article-card">
                <img src="{{asset('public/frontEnd/images/article1.jpg')}}" alt="Article Image" class="article-image">
                <div class="article-content">
                    <div class="article-meta">
                        <div class="article-author">
                            <i class="fa fa-user"></i>
                            <span>মনির আলিম</span>
                        </div>
                        <div class="article-reads">READ : 142</div>
                    </div>
                    <p class="article-excerpt">undefined</p>
                    <div class="btn-wrapper">
                        <a href="#" class="read-more-btn">Read More</a>
                    </div>
                </div>
            </div>

            <!-- Article Card 2 -->
            <div class="article-card">
                <img src="{{asset('public/frontEnd/images/article2.jpg')}}" alt="Article Image" class="article-image">
                <div class="article-content">
                    <div class="article-meta">
                        <div class="article-author">
                            <i class="fa fa-user"></i>
                            <span>GUARDIAN PUBLICATIONS</span>
                        </div>
                        <div class="article-reads">READ : 339</div>
                    </div>
                    <p class="article-excerpt">undefined</p>
                    <div class="btn-wrapper">
                        <a href="#" class="read-more-btn">Read More</a>
                    </div>
                </div>
            </div>

            <!-- Article Card 3 -->
            <div class="article-card">
                <img src="{{asset('public/frontEnd/images/article3.jpg')}}" alt="Article Image" class="article-image">
                <div class="article-content">
                    <div class="article-meta">
                        <div class="article-author">
                            <i class="fa fa-user"></i>
                            <span>GUARDIAN PUBLICATIONS</span>
                        </div>
                        <div class="article-reads">READ : 93</div>
                    </div>
                    <p class="article-excerpt">undefined</p>
                    <div class="btn-wrapper">
                        <a href="#" class="read-more-btn">Read More</a>
                    </div>
                </div>
            </div>

            <!-- Article Card 4 -->
            <div class="article-card">
                <img src="{{asset('public/frontEnd/images/article4.jpg')}}" alt="Article Image" class="article-image">
                <div class="article-content">
                    <div class="article-meta">
                        <div class="article-author">
                            <i class="fa fa-user"></i>
                            <span>GUARDIAN PUBLICATIONS</span>
                        </div>
                        <div class="article-reads">READ : 227</div>
                    </div>
                    <p class="article-excerpt">undefined</p>
                    <div class="btn-wrapper">
                        <a href="#" class="read-more-btn">Read More</a>
                    </div>
                </div>
            </div>

            <!-- Article Card 5 -->
            <div class="article-card">
                <img src="{{asset('public/frontEnd/images/article5.jpg')}}" alt="Article Image" class="article-image">
                <div class="article-content">
                    <div class="article-meta">
                        <div class="article-author">
                            <i class="fa fa-user"></i>
                            <span>GUARDIAN PUBLICATIONS</span>
                        </div>
                        <div class="article-reads">READ : 54</div>
                    </div>
                    <p class="article-excerpt">undefined</p>
                    <div class="btn-wrapper">
                        <a href="#" class="read-more-btn">Read More</a>
                    </div>
                </div>
            </div>

            <!-- Article Card 6 -->
            <div class="article-card">
                <img src="{{asset('public/frontEnd/images/article6.jpg')}}" alt="Article Image" class="article-image">
                <div class="article-content">
                    <div class="article-meta">
                        <div class="article-author">
                            <i class="fa fa-user"></i>
                            <span>GUARDIAN PUBLICATIONS</span>
                        </div>
                        <div class="article-reads">READ : 180</div>
                    </div>
                    <p class="article-excerpt">undefined</p>
                    <div class="btn-wrapper">
                        <a href="#" class="read-more-btn">Read More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
@push('script')
<script>
    // Add any interactive features if needed
</script>
@endpush