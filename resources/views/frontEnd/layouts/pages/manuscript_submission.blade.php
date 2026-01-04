@extends('frontEnd.layouts.master') 
@section('title','Contact Form')
@push('css')
<link rel="stylesheet" href="{{asset('public/frontEnd/css/jquery-ui.css')}}" />
<style>
    .contact-form-section {
        background: #f8f8f8;
        padding: 40px 0;
        min-height: 100vh;
    }
    .form-container {
        max-width: 900px;
        margin: 0 auto;
        background: white;
        padding: 30px;
        border: 1px solid #ddd;
    }
    .form-header {
        background: #dc3545;
        color: white;
        padding: 10px 30px;
        border-radius: 5px;
        text-align: center;
        margin-bottom: 30px;
        display: inline-block;
        font-size: 15px;
        font-weight: 500;
    }
    .header-wrapper {
        text-align: center;
        margin-bottom: 20px;
    }
    .form-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        margin-bottom: 10px;
    }
    .form-row-2 {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        margin-bottom: 10px;
    }
    .form-group {
        margin-bottom: 10px;
    }
    .form-group.full-width {
        width: 100%;
        grid-column: 1 / -1;
    }
    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ced4da !important;
        border-radius: 4px;
        font-size: 14px;
        box-sizing: border-box;
        background: white;
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
    }
    .form-control:focus {
        outline: none;
        border-color: #80bdff !important;
        box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
    }
    textarea.form-control {
        min-height: 120px;
        resize: vertical;
        border: 1px solid #ced4da !important;
    }
    .file-upload-row {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        gap: 15px;
        align-items: center;
        margin-bottom: 20px;
    }
    .file-input-wrapper {
        border: 2px dashed #ced4da !important;
        padding: 30px 20px;
        text-align: center;
        border-radius: 4px;
        cursor: pointer;
        background: white;
    }
    .file-input-wrapper input[type="file"] {
        display: none;
    }
    .file-input-label {
        color: #666;
        font-size: 13px;
        display: block;
    }
    .or-text {
        color: #333;
        font-weight: 600;
        font-size: 14px;
    }
    .terms-group {
        display: flex;
        align-items: flex-start;
        margin: 25px 0;
    }
    .terms-group input[type="checkbox"] {
        margin-right: 8px;
        margin-top: 4px;
        width: 16px;
        height: 16px;
    }
    .terms-group label {
        font-size: 14px;
        color: #333;
        line-height: 1.5;
    }
    .submit-btn {
        background: #dc3545;
        color: white;
        padding: 10px 60px;
        border: none;
        border-radius: 3px;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        float: right;
        transition: background 0.3s;
    }
    .submit-btn:hover {
        background: #c82333;
    }
    .info-box {
        background: #f9f9f9;
        padding: 20px 25px;
        border-radius: 3px;
        margin-bottom: 20px;
        border: 1px solid #d5d5d5;
    }
    .info-box ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .info-box ul li {
        padding: 6px 0;
        padding-left: 18px;
        position: relative;
        font-size: 13px;
        line-height: 1.7;
        color: #333;
    }
    .info-box ul li:before {
        content: "●";
        position: absolute;
        left: 0;
        color: #333;
        font-size: 10px;
    }
    .info-title {
        font-weight: 600;
        margin-bottom: 12px;
        color: #333;
        font-size: 14px;
    }
    .clearfix::after {
        content: "";
        display: table;
        clear: both;
    }
    
    /* Date input styling */
    input[type="date"].form-control {
        position: relative;
    }
    
    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }
        .form-row-2 {
            grid-template-columns: 1fr;
        }
        .file-upload-row {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush 
@section('content')
<section class="contact-form-section">
    <div class="container">
        <div class="form-container">
            <div class="header-wrapper">
                <div class="form-header">Contact Form | Application</div>
            </div>

            <form action="#" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="form-row">
                    <div class="form-group">
                        <input type="text" name="name" class="form-control" placeholder="Name *" required>
                    </div>
                    <div class="form-group">
                        <input type="date" name="date" class="form-control" placeholder="Application Date *">
                    </div>
                    <div class="form-group">
                        <input type="text" name="designation" class="form-control" placeholder="Designation *">
                    </div>
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <input type="text" name="mobile" class="form-control" placeholder="Mobile Number *" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" class="form-control" placeholder="Email">
                    </div>
                </div>

                <div class="form-group full-width">
                    <input type="text" name="subject" class="form-control" placeholder="Office Department *" required>
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <input type="text" name="address" class="form-control" placeholder="Delivery Address *">
                    </div>
                    <div class="form-group">
                        <input type="text" name="postal_code" class="form-control" placeholder="Delivery Postal Code *">
                    </div>
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <input type="text" name="district" class="form-control" placeholder="Delivery Division">
                    </div>
                    <div class="form-group">
                        <input type="text" name="upazila" class="form-control" placeholder="Nearest Delivery Point">
                    </div>
                </div>

                <div class="form-group full-width">
                    <textarea name="product_details" class="form-control" placeholder="Brief Description of Delivery (Within 150 words)"></textarea>
                </div>

                <div class="form-group full-width">
                    <textarea name="order_details" class="form-control" placeholder="Detailed Reason for Your Delivery Request and Why You Want to Receive It (Within 300 words)"></textarea>
                </div>

                <div class="file-upload-row">
                    <div class="file-input-wrapper">
                        <input type="file" name="attachment" id="fileInput" accept=".doc,.docx,.pdf">
                        <label for="fileInput" class="file-input-label">
                            Application Document (doc/pdf)
                        </label>
                    </div>
                    <span class="or-text">OR</span>
                    <div class="form-group">
                        <input type="text" name="attachment_link" class="form-control" placeholder="Provide Link (Dropbox)">
                    </div>
                </div>

                <div class="info-box">
                    <div class="info-title">Important Information:</div>
                    <ul>
                        <li>Please specify the name and daily/weekly/monthly total quantity of the product/service you want to order.</li>
                        <li>Please verify the information you have filled in here.</li>
                        <li>By placing an order for product/service, you have agreed to the terms and conditions of EC Market.</li>
                        <li>Please provide your correct and complete mobile number to receive the product/service. It may be on a different route.</li>
                        <li>We will verify your application and complete the necessary process. Please be patient. Confirm delivery using mobile dial. We will contact you based on your application.</li>
                    </ul>
                </div>

                <div class="terms-group">
                    <input type="checkbox" name="terms" id="terms" required>
                    <label for="terms">I have verified that the above information is correct.</label>
                </div>

                <div class="clearfix">
                    <button type="submit" class="submit-btn">Submit</button>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection
@push('script')
<script>
    // File input change handler
    document.getElementById('fileInput').addEventListener('change', function(e) {
        const fileName = e.target.files[0]?.name;
        if (fileName) {
            document.querySelector('.file-input-label').textContent = fileName;
        }
    });
</script>
@endpush