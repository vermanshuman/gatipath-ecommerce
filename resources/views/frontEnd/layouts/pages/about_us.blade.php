@extends('frontEnd.layouts.master') 
@section('title','About Us')
@push('css')
<style>
    .about-section {
        background: #f8f8f8;
        padding: 40px 0;
        min-height: 100vh;
    }
    .about-container {
        max-width: 1200px;
        margin: 0 auto;
        background: white;
        padding: 40px;
        border: 1px solid #ddd;
    }
    .about-header {
        background: #dc3545;
        color: white;
        padding: 12px 30px;
        border-radius: 5px;
        text-align: center;
        margin-bottom: 30px;
        display: inline-block;
        font-size: 16px;
        font-weight: 500;
    }
    .header-wrapper {
        text-align: center;
        margin-bottom: 30px;
    }
    .about-content {
        line-height: 1.8;
        color: #333;
        font-size: 14px;
    }
    .about-content h3 {
        color: #dc3545;
        font-size: 18px;
        font-weight: 600;
        margin-top: 25px;
        margin-bottom: 15px;
    }
    .about-content h4 {
        color: #333;
        font-size: 16px;
        font-weight: 600;
        margin-top: 20px;
        margin-bottom: 12px;
    }
    .about-content p {
        margin-bottom: 15px;
        text-align: justify;
    }
    .about-content ul {
        list-style: none;
        padding: 0;
        margin: 15px 0;
    }
    .about-content ul li {
        padding: 5px 0;
        padding-left: 20px;
        position: relative;
    }
    .about-content ul li:before {
        content: "●";
        position: absolute;
        left: 0;
        color: #dc3545;
        font-size: 12px;
    }
    .highlight-box {
        background: #fff3cd;
        border-left: 4px solid #ffc107;
        padding: 15px 20px;
        margin: 20px 0;
    }
    .info-table {
        width: 100%;
        margin: 20px 0;
        border-collapse: collapse;
    }
    .info-table td {
        padding: 8px 0;
        border-bottom: 1px solid #f0f0f0;
    }
    .info-table td:first-child {
        font-weight: 600;
        width: 200px;
        color: #555;
    }
    .contact-info {
        background: #f9f9f9;
        padding: 20px;
        border-radius: 5px;
        margin-top: 30px;
        border: 1px solid #e0e0e0;
    }
    .contact-info h4 {
        color: #dc3545;
        margin-bottom: 15px;
    }
</style>
@endpush 
@section('content')
{{-- // About Us Section // --}}
<section class="about-section">
    <div class="container">
        <div class="about-container">
            <div class="header-wrapper">
                <div class="about-header">About Us (গতিপথ পরিচিতি)</div>
            </div>

            <div class="about-content">
                <p>
                    At GatiPath, we envision a digital Bangladesh where every citizen, from bustling cities to remote villages, can access quality products and services with ease. Founded on the principles of innovation, accessibility, and customer satisfaction, we are more than just an e-commerce platform – we are your trusted partner in progress.
                </p>

                <p>
                    আমরা মনে করি যে প্রযুক্তি মানুষের জীবনকে সহজ করার জন্য। আর সে লক্ষ্যে প্রতিটি গ্রামে-শহরে মানুষের দোরগোড়ায় পৌঁছে দিতে চাই সেরা পণ্য ও সেবা। গতিপথ শুধুমাত্র একটি ই-কমার্স প্ল্যাটফর্ম নয়, এটি আপনার বিশ্বস্ত সঙ্গী – যা আপনার প্রতিটি প্রয়োজন পূরণে প্রতিশ্রুতিবদ্ধ।
                </p>

                <h3>Our Mission (আমাদের লক্ষ্য)</h3>
                <p>
                    Our mission is to bridge the gap between buyers and sellers across Bangladesh by providing a seamless, secure, and efficient online marketplace. We aim to:
                </p>
                <ul>
                    <li>Empower local businesses and entrepreneurs</li>
                    <li>Provide customers with authentic products at competitive prices</li>
                    <li>Ensure fast and reliable delivery nationwide</li>
                    <li>Create employment opportunities in logistics and technology</li>
                    <li>Promote digital literacy and e-commerce adoption</li>
                </ul>

                <h3>What We Offer (আমরা কী প্রদান করি)</h3>
                
                <h4>Wide Range of Products:</h4>
                <ul>
                    <li>Electronics & Gadgets</li>
                    <li>Fashion & Apparel</li>
                    <li>Home & Living</li>
                    <li>Health & Beauty</li>
                    <li>Books & Stationery</li>
                    <li>Sports & Outdoor</li>
                    <li>Groceries & Daily Essentials</li>
                    <li>Baby & Kids Products</li>
                    <li>Automotive Accessories</li>
                    <li>Agricultural Products</li>
                </ul>

                <h4>Customer-Centric Services:</h4>
                <ul>
                    <li>Easy Returns & Refunds</li>
                    <li>Secure Payment Options (Cash on Delivery, Mobile Banking, Cards)</li>
                    <li>24/7 Customer Support</li>
                    <li>Product Warranty & Authenticity Guarantee</li>
                    <li>Fast Delivery Across Bangladesh</li>
                </ul>

                <div class="highlight-box">
                    <strong>বিশেষ সুবিধা:</strong> আমরা সারাদেশে দ্রুততম ডেলিভারি সেবা প্রদান করি। শহর থেকে গ্রাম - সর্বত্র আমরা পৌঁছে যাই আপনার পছন্দের পণ্য নিয়ে। ক্যাশ অন ডেলিভারি, মোবাইল ব্যাংকিং এবং কার্ড পেমেন্ট - সব ধরনের সুবিধা রয়েছে।
                </div>

                <h3>Why Choose GatiPath? (কেন গতিপথ বেছে নেবেন?)</h3>
                <ul>
                    <li><strong>Authentic Products:</strong> সকল পণ্যের সত্যতা যাচাই করা এবং গ্যারান্টিযুক্ত</li>
                    <li><strong>Competitive Prices:</strong> বাজারের সেরা দামে পণ্য কিনুন</li>
                    <li><strong>Trusted Sellers:</strong> যাচাইকৃত এবং বিশ্বস্ত বিক্রেতা</li>
                    <li><strong>Secure Transactions:</strong> সম্পূর্ণ নিরাপদ লেনদেন ব্যবস্থা</li>
                    <li><strong>Fast Delivery:</strong> দ্রুততম ডেলিভারি সেবা</li>
                    <li><strong>Easy Returns:</strong> ৭ দিনের রিটার্ন পলিসি</li>
                    <li><strong>24/7 Support:</strong> যেকোনো সময় গ্রাহক সেবা</li>
                </ul>

                <h3>Our Vision (আমাদের স্বপ্ন)</h3>
                <p>
                    We envision becoming Bangladesh's most trusted and preferred e-commerce platform, where quality meets affordability, and convenience meets reliability. We aspire to:
                </p>
                <ul>
                    <li>Reach every corner of Bangladesh with our services</li>
                    <li>Support 100,000+ local businesses and artisans</li>
                    <li>Create 50,000+ employment opportunities</li>
                    <li>Digitize rural markets and empower village entrepreneurs</li>
                    <li>Contribute to building a Digital Bangladesh</li>
                </ul>

                <h3>Our Journey (আমাদের যাত্রা)</h3>
                <p>
                    Started in 2020, GatiPath has grown from a small startup to one of Bangladesh's leading e-commerce platforms. With over 1 million satisfied customers, 10,000+ registered sellers, and partnerships with major brands, we continue to expand our reach and improve our services every day.
                </p>

                <div class="info-table">
                    <table width="100%">
                        <tr>
                            <td>Year Established:</td>
                            <td>2020</td>
                        </tr>
                        <tr>
                            <td>Total Customers:</td>
                            <td>1,000,000+</td>
                        </tr>
                        <tr>
                            <td>Registered Sellers:</td>
                            <td>10,000+</td>
                        </tr>
                        <tr>
                            <td>Products Available:</td>
                            <td>500,000+</td>
                        </tr>
                        <tr>
                            <td>Delivery Coverage:</td>
                            <td>All 64 Districts of Bangladesh</td>
                        </tr>
                        <tr>
                            <td>Delivery Time:</td>
                            <td>1-3 Days (Dhaka), 3-7 Days (Outside Dhaka)</td>
                        </tr>
                        <tr>
                            <td>Payment Methods:</td>
                            <td>Cash on Delivery, bKash, Nagad, Rocket, Credit/Debit Cards</td>
                        </tr>
                    </table>
                </div>

                <h3>Our Team (আমাদের টিম)</h3>
                <p>
                    Behind GatiPath is a dedicated team of professionals passionate about technology, customer service, and innovation. From our tech developers to logistics partners, customer support to marketing experts – every team member works tirelessly to ensure your satisfaction.
                </p>

                <h3>Social Responsibility (সামাজিক দায়বদ্ধতা)</h3>
                <p>
                    We believe in giving back to society. Through our platform, we:
                </p>
                <ul>
                    <li>Support local artisans and small businesses</li>
                    <li>Promote eco-friendly products</li>
                    <li>Contribute to education and healthcare initiatives</li>
                    <li>Empower women entrepreneurs</li>
                    <li>Participate in disaster relief and community development</li>
                </ul>

                <div class="contact-info">
                    <h4>Get in Touch (যোগাযোগ করুন)</h4>
                    <table class="info-table">
                        <tr>
                            <td>Corporate Office:</td>
                            <td>House #123, Road #12, Block C, Bashundhara R/A, Dhaka-1229</td>
                        </tr>
                        <tr>
                            <td>Email:</td>
                            <td>info@gatipath.com.bd</td>
                        </tr>
                        <tr>
                            <td>Helpline:</td>
                            <td>+880 1234-567890 (9 AM - 9 PM)</td>
                        </tr>
                        <tr>
                            <td>WhatsApp:</td>
                            <td>+880 1987-654321</td>
                        </tr>
                        <tr>
                            <td>Website:</td>
                            <td>www.gatipath.com.bd</td>
                        </tr>
                        <tr>
                            <td>Facebook:</td>
                            <td>fb.com/gatipathbd</td>
                        </tr>
                    </table>
                </div>

                <p style="margin-top: 30px; text-align: center; font-size: 16px; font-weight: 600; color: #dc3545;">
                    Thank you for choosing GatiPath – আপনার বিশ্বস্ত অনলাইন শপিং পার্টনার!
                </p>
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