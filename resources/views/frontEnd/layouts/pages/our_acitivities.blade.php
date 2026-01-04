@extends('frontEnd.layouts.master') 
@section('title','Our Articles')
@push('css')
<style>
    .articles-section {
        background: #f8f8f8;
        padding: 40px 0;
        min-height: 100vh;
    }
    .articles-header {
        background: #dc3545;
        color: white;
        padding: 12px 40px;
        border-radius: 5px;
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
    .articles-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(450px, 1fr));
        gap: 30px;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }
    .article-card {
        background: white;
        border-radius: 8px;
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
        height: 250px;
        object-fit: cover;
        background: #e9ecef;
    }
    .article-content {
        padding: 20px;
    }
    .article-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        font-size: 13px;
        color: #666;
    }
    .article-author {
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .article-author i {
        color: #dc3545;
    }
    .article-date {
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .article-date i {
        color: #dc3545;
    }
    .article-stats {
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .article-title {
        font-size: 18px;
        font-weight: 600;
        color: #333;
        margin-bottom: 15px;
        line-height: 1.4;
    }
    .article-excerpt {
        font-size: 14px;
        color: #666;
        line-height: 1.6;
        margin-bottom: 20px;
    }
    .read-more-btn {
        background: #dc3545;
        color: white;
        padding: 10px 30px;
        border: none;
        border-radius: 25px;
        font-size: 14px;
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
            <div class="articles-header">আমাদের কার্যক্রম</div>
        </div>

        <div class="articles-grid">
            <!-- Article Card 1 -->
            <div class="article-card">
                <img src="{{asset('public/frontEnd/images/article1.jpg')}}" alt="Article Image" class="article-image">
                <div class="article-content">
                    <div class="article-meta">
                        <div class="article-author">
                            <i class="fa fa-user"></i>
                            <span>পাউলিয়ান সার্ভিসকম্পস</span>
                        </div>
                        <div class="article-stats">
                            <div class="article-date">
                                <i class="fa fa-calendar"></i>
                                <span>NOV 23, 2024</span>
                            </div>
                            <span style="margin-left: 15px;">READ : ১১৫</span>
                        </div>
                    </div>
                    <h3 class="article-title">পাউলিয়ান সার্ভিসকম্পস</h3>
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
                            <span>বিশিষ্ট কৃষি আবদুল হামীদ খাঁ</span>
                        </div>
                        <div class="article-stats">
                            <div class="article-date">
                                <i class="fa fa-calendar"></i>
                                <span>SEP 17, 2024</span>
                            </div>
                            <span style="margin-left: 15px;">READ : ১৮০</span>
                        </div>
                    </div>
                    <h3 class="article-title">বিশিষ্ট কৃষি আবদুল হামীদ খাঁ</h3>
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
                            <span>Author Name</span>
                        </div>
                        <div class="article-stats">
                            <div class="article-date">
                                <i class="fa fa-calendar"></i>
                                <span>AUG 15, 2024</span>
                            </div>
                            <span style="margin-left: 15px;">READ : ২৫০</span>
                        </div>
                    </div>
                    <h3 class="article-title">Sample Article Title</h3>
                    <p class="article-excerpt">This is a sample excerpt for the article. It provides a brief description of what the article is about.</p>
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
                            <span>Author Name</span>
                        </div>
                        <div class="article-stats">
                            <div class="article-date">
                                <i class="fa fa-calendar"></i>
                                <span>JUL 20, 2024</span>
                            </div>
                            <span style="margin-left: 15px;">READ : ৩২০</span>
                        </div>
                    </div>
                    <h3 class="article-title">Another Article Title</h3>
                    <p class="article-excerpt">Another sample excerpt that describes the content of this particular article.</p>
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