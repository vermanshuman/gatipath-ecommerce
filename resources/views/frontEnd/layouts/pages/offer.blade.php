@extends('frontEnd.layouts.master') 
@section('title','Special Packages')
@push('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css" />
<style>
    .special-package-section {
        background: #fff;
        padding: 40px 0;
    }
    .section-title {
        text-align: center;
        font-size: 24px;
        font-weight: 600;
        color: #c82333;
        margin-bottom: 30px;
    }
    .package-carousel {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 50px;
        position: relative;
    }
    .package-card {
        margin: 0 10px;
        outline: none;
    }
    .package-inner {
        background: linear-gradient(135deg, #f5e6d3 0%, #d4b896 100%);
        border: 4px solid #8b6f47;
        border-radius: 15px;
        padding: 30px;
        position: relative;
        min-height: 200px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }
    .package-left {
        flex: 1;
    }
    .package-badge {
        position: absolute;
        top: -10px;
        right: 20px;
        background: #dc3545;
        color: white;
        padding: 8px 20px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 600;
        box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }
    .package-title {
        font-size: 22px;
        font-weight: 700;
        color: #333;
        margin-bottom: 15px;
        line-height: 1.3;
    }
    .package-subtitle {
        font-size: 16px;
        color: #555;
        margin-bottom: 10px;
    }
    .package-price-box {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-top: 15px;
    }
    .original-price {
        font-size: 16px;
        color: #666;
        text-decoration: line-through;
    }
    .discount-price {
        font-size: 24px;
        font-weight: 700;
        color: #dc3545;
    }
    .package-features {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-top: 15px;
        flex-wrap: wrap;
    }
    .feature-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: #555;
    }
    .feature-icon {
        width: 20px;
        height: 20px;
    }
    .order-btn {
        background: #dc3545;
        color: white;
        padding: 10px 25px;
        border: none;
        border-radius: 5px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        margin-top: 10px;
        transition: background 0.3s;
    }
    .order-btn:hover {
        background: #c82333;
    }
    .package-books {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
    }
    .book-img {
        height: 180px;
        width: auto;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        border-radius: 3px;
    }
    .package-count {
        position: absolute;
        bottom: 15px;
        right: 20px;
        font-size: 13px;
        color: #666;
    }
    
    /* Slick Carousel Custom Arrows */
    .slick-prev,
    .slick-next {
        width: 40px;
        height: 40px;
        z-index: 10;
    }
    .slick-prev:before,
    .slick-next:before {
        font-size: 40px;
        color: #8b6f47;
    }
    .slick-prev {
        left: -5px;
    }
    .slick-next {
        right: -5px;
    }
    
    @media (max-width: 768px) {
        .package-inner {
            flex-direction: column;
        }
        .package-books {
            margin-top: 20px;
        }
        .book-img {
            height: 140px;
        }
    }
</style>
@endpush 
@section('content')
<section class="special-package-section">
    <div class="container">
        <h2 class="section-title">Special Package</h2>
        
        <div class="package-carousel">
            <!-- Package Card 1 -->
            <div class="package-card">
                <div class="package-inner">
                    <span class="package-badge">১৩০৫</span>
                    <div class="package-left">
                        <h3 class="package-title">ড. মুহিতুল রহমানের<br>দুটি বই সংগ্রহ করুন</h3>
                        <div class="package-price-box">
                            <span class="original-price">মোট মূল্য : ১৩০/-</span>
                            <span class="discount-price">প্যাকেজ মূল্য : ৭০০/-</span>
                        </div>
                        <div class="package-features">
                            <div class="feature-item">
                                <img src="src={{asset('public/frontEnd/images/package1.jpg')}}" alt="Delivery" class="feature-icon">
                                <span>অল্প দূর ক্রেতা দায়</span>
                            </div>
                        </div>
                        <button class="order-btn">অর্ডার করুন</button>
                    </div>
                    <div class="package-books">
                        <img src="{{asset('public/frontEnd/images/package1.jpg')}}" alt="Book 1" class="book-img">
                        <img src="{{asset('public/frontEnd/images/package1.jpg')}}" alt="Book 2" class="book-img">
                    </div>
                    <span class="package-count">অবশিষ্ট প্যাকেজ: ৫০০ সেট</span>
                </div>
            </div>

            <!-- Package Card 2 -->
            <div class="package-card">
                <div class="package-inner">
                    <span class="package-badge">১১২০/-</span>
                    <div class="package-left">
                        <h3 class="package-title">নতুন ৪টি বই</h3>
                        <p class="package-subtitle">ডায়াবেটিস, হার্টঅ্যাটাক ও<br>অ্যালকোহলিজমের বিষয়</p>
                        <div class="package-price-box">
                            <span class="discount-price">১১২০/-</span>
                        </div>
                        <div class="package-features">
                            <div class="feature-item">
                                <img src="src={{asset('public/frontEnd/images/package1.jpg')}}" alt="Delivery" class="feature-icon">
                                <span>আমরা বহন করবো প্যাকেজিং</span>
                            </div>
                            <div class="feature-item">
                                <img src="{{asset('public/frontEnd/images/truck-icon.png')}}" alt="Truck" class="feature-icon">
                                <span>ফ্রি হোম ডেলিভারি</span>
                            </div>
                        </div>
                        <button class="order-btn">অর্ডার করুন</button>
                    </div>
                    <div class="package-books">
                        <img src="{{asset('public/frontEnd/images/book3.jpg')}}" alt="Book 3" class="book-img">
                        <img src="{{asset('public/frontEnd/images/book4.jpg')}}" alt="Book 4" class="book-img">
                        <img src="{{asset('public/frontEnd/images/book5.jpg')}}" alt="Book 5" class="book-img">
                        <img src="{{asset('public/frontEnd/images/book6.jpg')}}" alt="Book 6" class="book-img">
                    </div>
                    <span class="package-count">অবশিষ্ট প্যাকেজ: ৭০০ সেট</span>
                </div>
            </div>

            <!-- Package Card 3 -->
            <div class="package-card">
                <div class="package-inner">
                    <span class="package-badge">৯৫০/-</span>
                    <div class="package-left">
                        <h3 class="package-title">স্পেশাল বুক<br>কালেকশন</h3>
                        <div class="package-price-box">
                            <span class="original-price">মোট মূল্য : ১২০০/-</span>
                            <span class="discount-price">প্যাকেজ মূল্য : ৯৫০/-</span>
                        </div>
                        <button class="order-btn">অর্ডার করুন</button>
                    </div>
                    <div class="package-books">
                        <img src="{{asset('public/frontEnd/images/book7.jpg')}}" alt="Book 7" class="book-img">
                        <img src="{{asset('public/frontEnd/images/book8.jpg')}}" alt="Book 8" class="book-img">
                    </div>
                    <span class="package-count">অবশিষ্ট প্যাকেজ: ৩০০ সেট</span>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
@push('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
<script>
    $(document).ready(function(){
        $('.package-carousel').slick({
            dots: false,
            infinite: true,
            speed: 500,
            slidesToShow: 2,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 4000,
            arrows: true,
            responsive: [
                {
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1,
                        arrows: false
                    }
                }
            ]
        });
    });
</script>
@endpush