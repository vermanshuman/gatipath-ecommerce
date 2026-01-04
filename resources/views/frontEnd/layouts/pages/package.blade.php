@extends('frontEnd.layouts.master') 
@section('title','Our Special Packages')
@push('css')
<style>
    .packages-section {
        background: #fff;
        padding: 40px 0;
        min-height: 100vh;
    }
    
    .packages-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px;
    }
    
    .packages-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 30px;
        margin-top: 30px;
    }
    
    .package-card {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
    }
    
    .package-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    
    .package-image {
        width: 100%;
        height: 250px;
        object-fit: cover;
        background: #f5f5f5;
        display: block;
    }
    
    .package-card-content {
        padding: 20px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    
    .package-card-title {
        font-size: 20px;
        font-weight: 600;
        color: #333;
        margin-bottom: 12px;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 56px;
    }
    
    .package-card-description {
        font-size: 14px;
        color: #666;
        line-height: 1.6;
        margin-bottom: 20px;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        flex-grow: 1;
    }
    
    .view-package-btn {
        background: #dc3545;
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
        text-decoration: none;
        display: block;
        width: 100%;
    }
    
    .view-package-btn:hover {
        background: #c82333;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
        color: white;
        text-decoration: none;
    }
    
    .no-packages-message {
        text-align: center;
        padding: 60px 20px;
        color: #666;
        font-size: 18px;
        grid-column: 1 / -1;
    }
    
    /* Pagination */
    .pagination-wrapper {
        text-align: center;
        margin-top: 50px;
    }
    
    .pagination {
        display: inline-flex;
        list-style: none;
        padding: 0;
        margin: 0;
        gap: 5px;
        align-items: center;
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
        border-radius: 50%;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
    }
    
    .pagination .disabled span {
        color: #ccc;
        cursor: not-allowed;
    }
    
    /* Responsive Design */
    @media (max-width: 1200px) {
        .packages-grid {
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }
    }
    
    @media (max-width: 768px) {
        .packages-section {
            padding: 30px 0;
        }
        
        .packages-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        
        .package-image {
            height: 200px;
        }
        
        .package-card-content {
            padding: 15px;
        }
        
        .package-card-title {
            font-size: 18px;
            min-height: 50px;
        }
        
        .package-card-description {
            font-size: 13px;
        }
        
        .view-package-btn {
            padding: 10px 20px;
            font-size: 14px;
        }
    }
    
    @media (max-width: 480px) {
        .packages-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        .package-image {
            height: 220px;
        }
        
        .package-card-title {
            font-size: 16px;
            min-height: 44px;
        }
        
        .package-card-description {
            font-size: 13px;
            margin-bottom: 15px;
        }
    }
</style>
@endpush 
@section('content')
<section class="packages-section">
    <div class="packages-container">
        <div class="packages-grid">
            @if(isset($packages) && (is_countable($packages) ? count($packages) > 0 : $packages->count() > 0))
                @foreach($packages as $package)
                @php
                    $imagePath = $package->image 
                        ? asset('public/frontEnd/images/' . $package->image)
                        : asset('public/frontEnd/images/package' . $package->id . '.jpg');
                @endphp
                <div class="package-card">
                    <img 
                        src="{{ $imagePath }}" 
                        alt="{{ $package->name }}" 
                        class="package-image"
                        onerror="this.src='{{ asset('public/frontEnd/images/package1.jpg') }}'"
                    >
                    <div class="package-card-content">
                        <h3 class="package-card-title">{{ $package->name }}</h3>
                        <p class="package-card-description">
                            {{ $package->description ?? $package->short_description ?? 'Explore our special package with carefully selected items.' }}
                        </p>
                        <a href="{{ route('package.detail', $package->slug) }}" class="view-package-btn">
                            View Package
                        </a>
                    </div>
                </div>
                @endforeach
            @else
                {{-- Example Packages for Demo --}}
                @php
                    $examplePackages = [
                        [
                            'name' => 'Premium Book Collection',
                            'slug' => 'premium-book-collection',
                            'description' => 'A curated collection of best-selling novels and educational books. Perfect for avid readers and students looking to expand their library.',
                            'image' => asset('public/frontEnd/images/package1.jpg')
                        ],
                        [
                            'name' => 'Academic Excellence Pack',
                            'slug' => 'academic-excellence-pack',
                            'description' => 'Essential textbooks and reference materials for students. Includes study guides and practice books to help you excel in your studies.',
                            'image' => asset('public/frontEnd/images/package2.jpg')
                        ],
                        [
                            'name' => 'Children\'s Story Collection',
                            'slug' => 'childrens-story-collection',
                            'description' => 'Delightful stories and picture books for young readers. Engaging content that sparks imagination and encourages reading habits.',
                            'image' => asset('public/frontEnd/images/package3.jpg')
                        ],
                        [
                            'name' => 'Professional Development Set',
                            'slug' => 'professional-development-set',
                            'description' => 'Business and professional books to enhance your career. Includes leadership guides, management books, and industry insights.',
                            'image' => asset('public/frontEnd/images/package4.jpg')
                        ],
                        [
                            'name' => 'Language Learning Bundle',
                            'slug' => 'language-learning-bundle',
                            'description' => 'Comprehensive language learning materials including grammar books, vocabulary guides, and practice workbooks for multiple languages.',
                            'image' => asset('public/frontEnd/images/package5.jpg')
                        ],
                        [
                            'name' => 'Science & Technology Pack',
                            'slug' => 'science-technology-pack',
                            'description' => 'Latest books on science, technology, and innovation. Stay updated with cutting-edge knowledge and scientific discoveries.',
                            'image' => asset('public/frontEnd/images/package6.jpg')
                        ],
                        [
                            'name' => 'History & Culture Collection',
                            'slug' => 'history-culture-collection',
                            'description' => 'Explore the rich tapestry of history and culture through carefully selected books covering various civilizations and eras.',
                            'image' => asset('public/frontEnd/images/package7.jpg')
                        ],
                        [
                            'name' => 'Creative Writing Essentials',
                            'slug' => 'creative-writing-essentials',
                            'description' => 'Everything you need to start your writing journey. Includes writing guides, prompts, and inspirational books for aspiring authors.',
                            'image' => asset('public/frontEnd/images/package8.jpg')
                        ]
                    ];
                @endphp
                @foreach($examplePackages as $example)
                    <div class="package-card">
                        <img 
                            src="{{ $example['image'] }}" 
                            alt="{{ $example['name'] }}" 
                            class="package-image"
                            onerror="this.src='{{ asset('public/frontEnd/images/package1.jpg') }}'"
                        >
                        <div class="package-card-content">
                            <h3 class="package-card-title">{{ $example['name'] }}</h3>
                            <p class="package-card-description">
                                {{ $example['description'] }}
                            </p>
                            <a href="{{ route('package.detail', $example['slug']) }}" class="view-package-btn">
                                View Package
                            </a>
                    </div>
                </div>
                @endforeach
            @endif
        </div>

        <!-- Pagination -->
        @if(isset($packages) && method_exists($packages, 'hasPages') && $packages->hasPages())
        <div class="pagination-wrapper">
            {{ $packages->links('pagination::bootstrap-4') }}
        </div>
        @endif
    </div>
</section>

@endsection
@push('script')
<script>
    // Optional: Add any additional interactions if needed
    document.querySelectorAll('.view-package-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            // Link navigation will handle the routing
        });
    });
</script>
@endpush