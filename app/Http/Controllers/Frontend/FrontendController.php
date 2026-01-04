<?php

namespace App\Http\Controllers\Frontend;

use App\Models\ViewDetailLog;
use shurjopayv2\ShurjopayLaravelPackage8\Http\Controllers\ShurjopayController;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Childcategory;
use App\Models\Product;
use App\Models\ProductVariantPrice;
use App\Models\District;
use App\Models\CreatePage;
use App\Models\Campaign;
use App\Models\Banner;
use App\Models\ShippingCharge;
use App\Models\Productcolor;
use App\Models\Productsize;
use App\Models\Customer;
use App\Models\OrderDetails;
use App\Models\Payment;
use App\Models\Order;
use App\Models\Review;
use App\Models\Contact;
use App\Models\GeneralSetting;
use App\Models\IncompleteOrder;
use App\Models\Author;
use App\Models\Package;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cookie;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Mail\ContactMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Helpers\OrderHelper;
use SebastianBergmann\Environment\Console;

class FrontendController extends Controller
{
    public function index()
    {
        $generalsetting = GeneralSetting::where('status', 1)->limit(1)->first();

        $frontcategory = Category::where(['status' => 1])
            ->select('id', 'name', 'image', 'icon', 'slug', 'status')
            ->get();
        $sliders = Banner::where(['status' => 1, 'category_id' => 1])
            ->select('id', 'image', 'link')
            ->get();

        $campaognads = Banner::where(['status' => 1, 'category_id' => 7])
            ->select('id', 'image', 'link')
            ->limit(1)
            ->get();

        $sliderbottomads = Banner::where(['status' => 1, 'category_id' => 5])
            ->select('id', 'image', 'link')
            ->limit(1)
            ->get();

        $footertopads = Banner::where(['status' => 1, 'category_id' => 6])
            ->select('id', 'image', 'link')
            ->limit(1)
            ->get();

        $homepageads = Banner::where(['status' => 1, 'category_id' => 10])
            ->select('id', 'image', 'link')
            ->limit(1)
            ->get();

        $homepageads2 = Banner::where(['status' => 1, 'category_id' => 11])
            ->select('id', 'image', 'link')
            ->limit(1)
            ->get();

        $hitdealsbaner = Banner::where(['status' => 1, 'category_id' => 9])
            ->select('id', 'image', 'link')
            ->limit(1)
            ->get();

        $flas_sales = Product::where(['status' => 1, 'flashsale' => 1])
            ->orderBy('id', 'DESC')
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'sold', 'stock')
            ->with('prosizes', 'procolors')
            ->limit(12)
            ->get();
     $new_published = Product::orderBy('created_at', 'DESC')
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'sold', 'stock')
            ->with('prosizes', 'procolors')
            ->limit(12)
            ->get();
        $popular_ids = ViewDetailLog::select('product_id')
            ->groupBy('product_id')
            ->orderByRaw('COUNT(*) DESC')
            ->take(10)
            ->get()->toArray();
        $populars = Product::whereIn('id', $popular_ids)
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'sold', 'stock')
            ->withCount('view_detail_log')
            ->with('prosizes', 'procolors','view_detail_log')
            ->orderByDesc('view_detail_log_count')
            ->limit(12)
            ->get();


        $bestsell_ids = OrderDetails::select('product_id')
            ->groupBy('product_id')
            ->orderByRaw('COUNT(*) DESC')
            ->take(10)
            ->get()->toArray();
        $bestsells = Product::whereIn('id', $popular_ids)
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'sold', 'stock')          
            ->with('prosizes', 'procolors','view_detail_log')          
            ->limit(12)
            ->get();

        $hotdeal_top = Product::where(['status' => 1, 'topsale' => 1])
            ->orderBy('id', 'DESC')
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'stock')
            ->with('prosizes', 'procolors')
            ->limit(12)
            ->get();

        $hotdeal_bottom = Product::where(['status' => 1, 'topsale' => 1])
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'stock')
            ->skip(12)
            ->limit(12)
            ->get();

        if ($generalsetting->show_category_wise_products) {
            $homeproducts = Category::where(['front_view' => 1, 'status' => 1])
                ->orderBy('id', 'ASC')
                ->with(['products', 'products.image', 'products.prosize', 'products.procolor'])
                ->get()
                ->map(function ($query) {
                    $query->setRelation('products', $query->products->take(6));
                    return $query;
                });
        } else {
            $homeproducts = null;
        }

        $reviews = Banner::where(['status' => 1, 'category_id' => 8])
            ->select('id', 'image', 'link')
            ->limit(3)
            ->get();

        if ($generalsetting->show_all_products) {
            $all_products = Product::where(['status' => 1])
                ->inRandomOrder()
                ->select('id', 'name', 'slug', 'new_price', 'old_price', 'sold', 'stock')
                ->with('prosizes', 'procolors')
                ->limit(14)
                ->get();
        } else {
            $all_products = null;
        }

        return view('frontEnd.layouts.pages.index', compact(
            'sliders',
            'frontcategory',
            'hotdeal_top',
            'hotdeal_bottom',
            'homeproducts',
            'sliderbottomads',
            'footertopads',
            'homepageads2',
            'hitdealsbaner',
            'homepageads',
            'flas_sales',
  'new_published',
            'populars',
            'bestsells',
            'campaognads',
            'reviews',
            'all_products'
        ));
    }
    // Add this method to your BookController or ProductController
       // ===========================
    // Add to cart with variant + stock check
    // ===========================
    public function cartStore(Request $request)
    {
        $request->validate([
            'id'            => 'required|integer',
            'qty'           => 'nullable|integer|min:1',
            'product_color' => 'nullable|integer',
            'product_size'  => 'nullable|integer',
        ]);

        $product = Product::with('image')->findOrFail($request->id);

        // ✅ 1) প্রোডাক্টের স্টক বের করি
        $availableStock = $this->getAvailableStock($product);
        $requestedQty   = max(1, (int)($request->qty ?? 1));

        // যদি স্টকের কোন কলামই না থাকে (stock/qty/quantity নেই), তখন স্টক চেক স্কিপ করবে
        if ($availableStock !== null) {

            // ✅ স্টক ০ বা কম হলে সরাসরি ব্লক
            if ($availableStock <= 0) {
                Toastr::error('এই পণ্যটি বর্তমানে স্টক আউট, অর্ডার করা যাবে না।', 'স্টক আউট!');
                return redirect()->back()->withInput();
            }

            // ✅ কার্টে আগে থেকে একই প্রোডাক্ট (একই ভ্যারিয়েন্ট) কত qty আছে, সেটা বের করি
            $alreadyInCart = Cart::instance('shopping')
                ->search(function ($cartItem, $rowId) use ($product, $request) {
                    if ($cartItem->id != $product->id) {
                        return false;
                    }

                    $colorId = $request->product_color ?? null;
                    $sizeId  = $request->product_size ?? null;

                    return ($cartItem->options->color_id ?? null) == $colorId
                        && ($cartItem->options->size_id ?? null) == $sizeId;
                })
                ->sum('qty');

            $totalRequested = $alreadyInCart + $requestedQty;

            // ✅ স্টকের চেয়ে বেশি চাইলে error
            if ($totalRequested > $availableStock) {
                Toastr::error(
                    'স্টকে যত আছে তার বেশি অর্ডার করা যাবে না। সর্বোচ্চ ' . $availableStock . ' টি নিতে পারবেন।',
                    'স্টক সীমা!'
                );
                return redirect()->back()->withInput();
            }
        }

        // ✅ Variant price খুঁজে বের করো
        $variantPrice = ProductVariantPrice::where('product_id', $product->id)
            ->when($request->product_color, function ($q) use ($request) {
                $q->where('color_id', $request->product_color);
            })
            ->when($request->product_size, function ($q) use ($request) {
                $q->where('size_id', $request->product_size);
            })
            ->first();

        // ✅ এখন price ঠিকভাবে fallback করো
        if ($variantPrice && $variantPrice->price > 0) {
            $finalPrice = $variantPrice->price;
        } elseif (!empty($product->new_price) && $product->new_price > 0) {
            $finalPrice = $product->new_price;
        } elseif (!empty($product->old_price) && $product->old_price > 0) {
            $finalPrice = $product->old_price;
        } else {
            $finalPrice = 1; // fallback price
        }

        // ✅ সব ঠিক থাকলে এখন কার্টে Add করো
        Cart::instance('shopping')->add([
            'id'    => $product->id,
            'name'  => $product->name,
            'qty'   => $requestedQty,
            'price' => $finalPrice,
            'options' => [
                'color_id'         => $request->product_color ?? null,
                'size_id'          => $request->product_size ?? null,
                'variant_price_id' => $variantPrice->id ?? null,
                'image'            => $product->image->image ?? null,
                'slug'             => $product->slug,
                'purchase_price'   => $product->purchase_price ?? null,
            ],
        ]);

        Toastr::success('Product added to cart successfully', 'Success!');

        // আগের সিস্টেম অনুযায়ী: যদি order_now থাকে → checkout এ পাঠাও
        if ($request->has('order_now')) {
            return redirect()->route('customer.checkout');
        }

        return redirect()->back();
    }

    // ===========================
    // Rest of original controller methods
    // ===========================
    public function storeIncompleteOrder(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'          => 'nullable|string|max:255',
                'phone'         => 'nullable|string|max:55',
                'address'       => 'nullable|string|max:500',
                'items'         => 'nullable|array',
                'product_image' => 'nullable|string',
                'product_link'  => 'nullable|string',
                'total_amount'  => 'nullable|numeric',
            ]);

            $total = isset($validated['total_amount']) ? floatval($validated['total_amount']) : 0;

            $incomplete = IncompleteOrder::updateOrCreate(
                [
                    'phone'   => $validated['phone'] ?? null,
                    'address' => $validated['address'] ?? null,
                ],
                [
                    'name'          => $validated['name'] ?? null,
                    'items'         => $validated['items'] ?? [],
                    'product_image' => $validated['product_image'] ?? null,
                    'product_link'  => $validated['product_link'] ?? null,
                    'total_amount'  => $total,
                ]
            );

            return response()->json([
                'status'  => 'success',
                'message' => 'Incomplete order saved successfully.',
                'data'    => $incomplete
            ], 200);
        } catch (\Exception $e) {
            Log::error('Incomplete order save failed: ' . $e->getMessage());
            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to save incomplete order: ' . $e->getMessage()
            ], 500);
        }
    }


    public function hotdeals(Request $request)
    {
        $products = Product::where(['status' => 1, 'topsale' => 1])
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'stock');

        if ($request->sort == 1) {
            $products = $products->orderBy('created_at', 'desc');
        } elseif ($request->sort == 2) {
            $products = $products->orderBy('created_at', 'asc');
        } elseif ($request->sort == 3) {
            $products = $products->orderBy('new_price', 'desc');
        } elseif ($request->sort == 4) {
            $products = $products->orderBy('new_price', 'asc');
        } elseif ($request->sort == 5) {
            $products = $products->orderBy('name', 'asc');
        } elseif ($request->sort == 6) {
            $products = $products->orderBy('name', 'desc');
        } else {
            $products = $products->latest();
        }

        $min_price = $products->min('new_price');
        $max_price = $products->max('new_price');
        if ($request->min_price && $request->max_price) {
            $products = $products->where('new_price', '>=', $request->min_price);
            $products = $products->where('new_price', '<=', $request->max_price);
        }
        $products = $products->paginate(36);
        return view('frontEnd.layouts.pages.hotdeals', compact('products'));
    }
    public function special_package(Request $request)
    {
        $packages = Package::where('status', 1);

        if ($request->sort == 1) {
            $packages = $packages->orderBy('created_at', 'desc');
        } elseif ($request->sort == 2) {
            $packages = $packages->orderBy('created_at', 'asc');
        } elseif ($request->sort == 3) {
            $packages = $packages->orderBy('package_price', 'desc');
        } elseif ($request->sort == 4) {
            $packages = $packages->orderBy('package_price', 'asc');
        } elseif ($request->sort == 5) {
            $packages = $packages->orderBy('name', 'asc');
        } elseif ($request->sort == 6) {
            $packages = $packages->orderBy('name', 'desc');
        } else {
            $packages = $packages->latest();
        }

        if ($request->min_price && $request->max_price) {
            $packages = $packages->where('package_price', '>=', $request->min_price);
            $packages = $packages->where('package_price', '<=', $request->max_price);
        }
        
        $packages = $packages->paginate(12);
        
        // If no packages found, set to empty collection to trigger examples
        if ($packages->total() == 0) {
            $packages = collect([]);
        }
        
        return view('frontEnd.layouts.pages.package', compact('packages'));
    }

    public function bookDetail($slug, Request $request)
    {
        $book = Product::where(['slug' => $slug, 'status' => 1])
                     ->with(['image', 'category', 'brand'])
                     ->firstOrFail();
        
        // Get package if provided
        $package = null;
        if ($request->has('package') && $request->package) {
            $package = Package::where('slug', $request->package)
                            ->where('status', 1)
                            ->first();
        }
        
        // Get related books (same category, exclude current book)
        $relatedBooks = Product::where('category_id', $book->category_id)
                              ->where('id', '!=', $book->id)
                              ->where('status', 1)
                              ->with('image')
                              ->limit(6)
                              ->get();
        
        return view('frontEnd.layouts.pages.book-detail', compact('book', 'package', 'relatedBooks'));
    }

    /**
     * Fetch all active packages for frontend listing
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getActivePackages()
    {
        return Package::where('status', 1)
            ->select('id', 'name', 'slug', 'image', 'package_price', 'old_price')
            ->latest()
            ->get();
    }

    /**
     * Fetch a single package by slug with related products
     * 
     * @param string $slug
     * @return \App\Models\Package
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function getPackageBySlug($slug)
    {
        return Package::where('slug', $slug)
            ->where('status', 1)
            ->with(['products' => function ($query) {
                $query->select('id', 'name', 'slug', 'new_price', 'old_price', 'description')
                      ->where('status', 1);
            }])
            ->firstOrFail();
    }

    /**
     * Fetch product (book) by slug for detail page
     * 
     * @param string $slug
     * @return \App\Models\Product
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function getProductBySlug($slug)
    {
        // Fetch product with all necessary relationships
        $product = Product::where('slug', $slug)
            ->where('status', 1)
            ->with([
                'image',
                'images',
                'category',
                'subcategory',
                'childcategory',
                'brand',
                'variantPrices.color',
                'variantPrices.size'
            ])
            ->firstOrFail();

        // Log the view
        $this->logProductView($product->id);

        return $product;
    }

    /**
     * Log product view in view_detail_logs table
     * 
     * @param int $productId
     * @return void
     */
    protected function logProductView($productId)
    {
        ViewDetailLog::create([
            'product_id' => $productId
        ]);
    }

    public function packageDetail($slug)
    {
        // Check if it's an example package
        $examplePackages = [
            'premium-book-collection' => [
                'name' => 'Premium Book Collection',
                'description' => 'A curated collection of best-selling novels and educational books. Perfect for avid readers and students looking to expand their library.',
                'image' => 'package1.jpg',
                'package_price' => 2500,
                'old_price' => 3000,
            ],
            'academic-excellence-pack' => [
                'name' => 'Academic Excellence Pack',
                'description' => 'Essential textbooks and reference materials for students. Includes study guides and practice books to help you excel in your studies.',
                'image' => 'package2.jpg',
                'package_price' => 2200,
                'old_price' => 2800,
            ],
            'childrens-story-collection' => [
                'name' => 'Children\'s Story Collection',
                'description' => 'Delightful stories and picture books for young readers. Engaging content that sparks imagination and encourages reading habits.',
                'image' => 'package3.jpg',
                'package_price' => 1800,
                'old_price' => 2200,
            ],
            'professional-development-set' => [
                'name' => 'Professional Development Set',
                'description' => 'Business and professional books to enhance your career. Includes leadership guides, management books, and industry insights.',
                'image' => 'package4.jpg',
                'package_price' => 3200,
                'old_price' => 4000,
            ],
            'language-learning-bundle' => [
                'name' => 'Language Learning Bundle',
                'description' => 'Comprehensive language learning materials including grammar books, vocabulary guides, and practice workbooks for multiple languages.',
                'image' => 'package5.jpg',
                'package_price' => 2100,
                'old_price' => 2600,
            ],
            'science-technology-pack' => [
                'name' => 'Science & Technology Pack',
                'description' => 'Latest books on science, technology, and innovation. Stay updated with cutting-edge knowledge and scientific discoveries.',
                'image' => 'package6.jpg',
                'package_price' => 2800,
                'old_price' => 3500,
            ],
            'history-culture-collection' => [
                'name' => 'History & Culture Collection',
                'description' => 'Explore the rich tapestry of history and culture through carefully selected books covering various civilizations and eras.',
                'image' => 'package7.jpg',
                'package_price' => 2400,
                'old_price' => 3000,
            ],
            'creative-writing-essentials' => [
                'name' => 'Creative Writing Essentials',
                'description' => 'Everything you need to start your writing journey. Includes writing guides, prompts, and inspirational books for aspiring authors.',
                'image' => 'package8.jpg',
                'package_price' => 1900,
                'old_price' => 2400,
            ],
        ];

        if (isset($examplePackages[$slug])) {
            // Create a fake package object for examples
            $exampleData = $examplePackages[$slug];
            $package = new Package();
            $package->id = 0;
            $package->name = $exampleData['name'];
            $package->slug = $slug;
            $package->description = $exampleData['description'];
            $package->short_description = $exampleData['description'];
            $package->package_price = $exampleData['package_price'];
            $package->old_price = $exampleData['old_price'];
            $package->image = $exampleData['image'];
            $package->status = 1;
            // Create empty products collection for examples
            $package->setRelation('products', collect([]));
        } else {
            // Try to find real package
            $package = Package::where('slug', $slug)
                             ->where('status', 1)
                             ->with(['products.image'])
                             ->firstOrFail();
        }
        
        return view('frontEnd.layouts.pages.package-detail', compact('package'));
    }
     public function manuscript_submission(Request $request)
    {
        $products = Product::where(['status' => 1, 'topsale' => 1])
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'stock');

        if ($request->sort == 1) {
            $products = $products->orderBy('created_at', 'desc');
        } elseif ($request->sort == 2) {
            $products = $products->orderBy('created_at', 'asc');
        } elseif ($request->sort == 3) {
            $products = $products->orderBy('new_price', 'desc');
        } elseif ($request->sort == 4) {
            $products = $products->orderBy('new_price', 'asc');
        } elseif ($request->sort == 5) {
            $products = $products->orderBy('name', 'asc');
        } elseif ($request->sort == 6) {
            $products = $products->orderBy('name', 'desc');
        } else {
            $products = $products->latest();
        }

        $min_price = $products->min('new_price');
        $max_price = $products->max('new_price');
        if ($request->min_price && $request->max_price) {
            $products = $products->where('new_price', '>=', $request->min_price);
            $products = $products->where('new_price', '<=', $request->max_price);
        }
        $products = $products->paginate(36);
        return view('frontEnd.layouts.pages.manuscript_submission', compact('products'));
    }
    public function about_us(Request $request)
    {
        $products = Product::where(['status' => 1, 'topsale' => 1])
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'stock');

        if ($request->sort == 1) {
            $products = $products->orderBy('created_at', 'desc');
        } elseif ($request->sort == 2) {
            $products = $products->orderBy('created_at', 'asc');
        } elseif ($request->sort == 3) {
            $products = $products->orderBy('new_price', 'desc');
        } elseif ($request->sort == 4) {
            $products = $products->orderBy('new_price', 'asc');
        } elseif ($request->sort == 5) {
            $products = $products->orderBy('name', 'asc');
        } elseif ($request->sort == 6) {
            $products = $products->orderBy('name', 'desc');
        } else {
            $products = $products->latest();
        }

        $min_price = $products->min('new_price');
        $max_price = $products->max('new_price');
        if ($request->min_price && $request->max_price) {
            $products = $products->where('new_price', '>=', $request->min_price);
            $products = $products->where('new_price', '<=', $request->max_price);
        }
        $products = $products->paginate(36);
        return view('frontEnd.layouts.pages.about_us', compact('products'));
    }
    public function blog(Request $request)
    {
        $products = Product::where(['status' => 1, 'topsale' => 1])
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'stock');

        if ($request->sort == 1) {
            $products = $products->orderBy('created_at', 'desc');
        } elseif ($request->sort == 2) {
            $products = $products->orderBy('created_at', 'asc');
        } elseif ($request->sort == 3) {
            $products = $products->orderBy('new_price', 'desc');
        } elseif ($request->sort == 4) {
            $products = $products->orderBy('new_price', 'asc');
        } elseif ($request->sort == 5) {
            $products = $products->orderBy('name', 'asc');
        } elseif ($request->sort == 6) {
            $products = $products->orderBy('name', 'desc');
        } else {
            $products = $products->latest();
        }

        $min_price = $products->min('new_price');
        $max_price = $products->max('new_price');
        if ($request->min_price && $request->max_price) {
            $products = $products->where('new_price', '>=', $request->min_price);
            $products = $products->where('new_price', '<=', $request->max_price);
        }
        $products = $products->paginate(36);
        return view('frontEnd.layouts.pages.blog', compact('products'));
    }
    public function writer(Request $request)
    {
        // Get all unique writers from products
        $writers = Product::where('status', 1)
            ->whereNotNull('writer')
            ->where('writer', '!=', '')
            ->select('writer')
            ->distinct()
            ->orderBy('writer', 'asc')
            ->get();

        return view('frontEnd.layouts.pages.writer', compact('writers'));
    }

    public function writerDetail($slug, Request $request)
    {
        // Decode the slug to get the writer name (URL decode)
        $writerName = urldecode(str_replace('-', ' ', $slug));
        
        // Find products by this writer (case-insensitive match)
        $products = Product::where('status', 1)
            ->whereNotNull('writer')
            ->where('writer', '!=', '')
            ->whereRaw('TRIM(writer) = ?', [trim($writerName)])
            ->with(['image', 'category'])
            ->orderBy('created_at', 'desc')
            ->get();

        // If not found with exact match, try case-insensitive
        if ($products->isEmpty()) {
            $products = Product::where('status', 1)
                ->whereNotNull('writer')
                ->where('writer', '!=', '')
                ->whereRaw('LOWER(TRIM(writer)) = ?', [strtolower(trim($writerName))])
                ->with(['image', 'category'])
                ->orderBy('created_at', 'desc')
                ->get();
        }

        // If still not found, throw 404
        if ($products->isEmpty()) {
            abort(404, 'Writer not found');
        }

        // Get the actual writer name from the first product
        $writer = trim($products->first()->writer);

        return view('frontEnd.layouts.pages.writer-detail', compact('writer', 'products'));
    }
    public function offer(Request $request)
    {
        $products = Product::where(['status' => 1, 'topsale' => 1])
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'stock');

        if ($request->sort == 1) {
            $products = $products->orderBy('created_at', 'desc');
        } elseif ($request->sort == 2) {
            $products = $products->orderBy('created_at', 'asc');
        } elseif ($request->sort == 3) {
            $products = $products->orderBy('new_price', 'desc');
        } elseif ($request->sort == 4) {
            $products = $products->orderBy('new_price', 'asc');
        } elseif ($request->sort == 5) {
            $products = $products->orderBy('name', 'asc');
        } elseif ($request->sort == 6) {
            $products = $products->orderBy('name', 'desc');
        } else {
            $products = $products->latest();
        }

        $min_price = $products->min('new_price');
        $max_price = $products->max('new_price');
        if ($request->min_price && $request->max_price) {
            $products = $products->where('new_price', '>=', $request->min_price);
            $products = $products->where('new_price', '<=', $request->max_price);
        }
        $products = $products->paginate(36);
        return view('frontEnd.layouts.pages.offer', compact('products'));
    }
    public function our_acitivities(Request $request)
    {
        $products = Product::where(['status' => 1, 'topsale' => 1])
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'stock');

        if ($request->sort == 1) {
            $products = $products->orderBy('created_at', 'desc');
        } elseif ($request->sort == 2) {
            $products = $products->orderBy('created_at', 'asc');
        } elseif ($request->sort == 3) {
            $products = $products->orderBy('new_price', 'desc');
        } elseif ($request->sort == 4) {
            $products = $products->orderBy('new_price', 'asc');
        } elseif ($request->sort == 5) {
            $products = $products->orderBy('name', 'asc');
        } elseif ($request->sort == 6) {
            $products = $products->orderBy('name', 'desc');
        } else {
            $products = $products->latest();
        }

        $min_price = $products->min('new_price');
        $max_price = $products->max('new_price');
        if ($request->min_price && $request->max_price) {
            $products = $products->where('new_price', '>=', $request->min_price);
            $products = $products->where('new_price', '<=', $request->max_price);
        }
        $products = $products->paginate(36);
        return view('frontEnd.layouts.pages.our_acitivities', compact('products'));
    }
    public function shop(Request $request)
    {
        $products = Product::where(['status' => 1])
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'stock');

        if ($request->sort == 1) {
            $products = $products->orderBy('created_at', 'desc');
        } elseif ($request->sort == 2) {
            $products = $products->orderBy('created_at', 'asc');
        } elseif ($request->sort == 3) {
            $products = $products->orderBy('new_price', 'desc');
        } elseif ($request->sort == 4) {
            $products = $products->orderBy('new_price', 'asc');
        } elseif ($request->sort == 5) {
            $products = $products->orderBy('name', 'asc');
        } elseif ($request->sort == 6) {
            $products = $products->orderBy('name', 'desc');
        } else {
            $products = $products->latest();
        }

        $min_price = $products->min('new_price');
        $max_price = $products->max('new_price');
        if ($request->min_price && $request->max_price) {
            $products = $products->where('new_price', '>=', $request->min_price);
            $products = $products->where('new_price', '<=', $request->max_price);
        }
        $products = $products->paginate(36);
        return view('frontEnd.layouts.pages.shop', compact('products'));
    }

    public function flashsales(Request $request)
    {
        $products = Product::where(['status' => 1, 'flashsale' => 1])
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'stock');

        if ($request->sort == 1) {
            $products = $products->orderBy('created_at', 'desc');
        } elseif ($request->sort == 2) {
            $products = $products->orderBy('created_at', 'asc');
        } elseif ($request->sort == 3) {
            $products = $products->orderBy('new_price', 'desc');
        } elseif ($request->sort == 4) {
            $products = $products->orderBy('new_price', 'asc');
        } elseif ($request->sort == 5) {
            $products = $products->orderBy('name', 'asc');
        } elseif ($request->sort == 6) {
            $products = $products->orderBy('name', 'desc');
        } else {
            $products = $products->latest();
        }

        $min_price = $products->min('new_price');
        $max_price = $products->max('new_price');
        if ($request->min_price && $request->max_price) {
            $products = $products->where('new_price', '>=', $request->min_price);
            $products = $products->where('new_price', '<=', $request->max_price);
        }
        $products = $products->paginate(36);
        return view('frontEnd.layouts.pages.flashsales', compact('products'));
    }
    public function all_books(Request $request)
    {
        $soldShow = $request->sold == 'show' ? true : false;
            $categoryName = (object)[
                'id' => 0,
                'name' => 'All Books',
                'slug' => 'all_books',
                'image' => '',
                'meta_description' => '',
                'subcategories' => collect([]),
            ];
            $category = Category::where(['status' => 1])->get();
            $products = Product::where(['status' => 1])
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'category_id', 'sold', 'stock');
            
            
            if ($request->sort == 1) {
                $products = $products->orderBy('created_at', 'desc');
            } elseif ($request->sort == 2) {
                $products = $products->orderBy('created_at', 'asc');
            } elseif ($request->sort == 3) {
                $products = $products->orderBy('new_price', 'desc');
            } elseif ($request->sort == 4) {
                $products = $products->orderBy('new_price', 'asc');
            } elseif ($request->sort == 5) {
                $products = $products->orderBy('name', 'asc');
            } elseif ($request->sort == 6) {
                $products = $products->orderBy('name', 'desc');
            } else {
                $products = $products->latest();
            }
            $min_price = $products->min('new_price');
            $max_price = $products->max('new_price');
            if ($request->min_price && $request->max_price) {
                $products = $products->where('new_price', '>=', $request->min_price);
                $products = $products->where('new_price', '<=', $request->max_price);
            }

            $products = $products->paginate(24);
            $subcategories = Subcategory::where(['status' => 1])->get();
            return view('frontEnd.layouts.pages.all_books', compact('category','categoryName','products', 'subcategories', 'min_price', 'max_price', 'soldShow'));
        
    }
    

    public function category($slug, Request $request)
    {
        $soldShow = $request->sold == 'show' ? true : false;
    
            $category = Category::where(['slug' => $slug, 'status' => 1])->first();
            $products = Product::where(['status' => 1, 'category_id' => $category->id])
                ->select('id', 'name', 'slug', 'new_price', 'old_price', 'category_id', 'sold', 'stock');
            $subcategories = Subcategory::where('category_id', $category->id)->get();

            if ($request->sort == 1) {
                $products = $products->orderBy('created_at', 'desc');
            } elseif ($request->sort == 2) {
                $products = $products->orderBy('created_at', 'asc');
            } elseif ($request->sort == 3) {
                $products = $products->orderBy('new_price', 'desc');
            } elseif ($request->sort == 4) {
                $products = $products->orderBy('new_price', 'asc');
            } elseif ($request->sort == 5) {
                $products = $products->orderBy('name', 'asc');
            } elseif ($request->sort == 6) {
                $products = $products->orderBy('name', 'desc');
            } else {
                $products = $products->latest();
            }

            $min_price = $products->min('new_price');
            $max_price = $products->max('new_price');
            if ($request->min_price && $request->max_price) {
                $products = $products->where('new_price', '>=', $request->min_price);
                $products = $products->where('new_price', '<=', $request->max_price);
            }

            $selectedSubcategories = $request->input('subcategory', []);
            $products = $products->when($selectedSubcategories, function ($query) use ($selectedSubcategories) {
                return $query->whereHas('subcategory', function ($subQuery) use ($selectedSubcategories) {
                    $subQuery->whereIn('id', $selectedSubcategories);
                });
            });

            $products = $products->paginate(24);
            return view('frontEnd.layouts.pages.category', compact('category', 'products', 'subcategories', 'min_price', 'max_price', 'soldShow'));
    }

    public function subcategory($slug, Request $request)
    {
        $soldShow = $request->sold == 'show' ? true : false;
        $subcategory = Subcategory::where(['slug' => $slug, 'status' => 1])->first();
        $products = Product::where(['status' => 1, 'subcategory_id' => $subcategory->id])
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'category_id', 'subcategory_id', 'sold', 'stock');
        $childcategories = Childcategory::where('subcategory_id', $subcategory->id)->get();

        if ($request->sort == 1) {
            $products = $products->orderBy('created_at', 'desc');
        } elseif ($request->sort == 2) {
            $products = $products->orderBy('created_at', 'asc');
        } elseif ($request->sort == 3) {
            $products = $products->orderBy('new_price', 'desc');
        } elseif ($request->sort == 4) {
            $products = $products->orderBy('new_price', 'asc');
        } elseif ($request->sort == 5) {
            $products = $products->orderBy('name', 'asc');
        } elseif ($request->sort == 6) {
            $products = $products->orderBy('name', 'desc');
        } else {
            $products = $products->latest();
        }

        $min_price = $products->min('new_price');
        $max_price = $products->max('new_price');
        if ($request->min_price && $request->max_price) {
            $products = $products->where('new_price', '>=', $request->min_price);
            $products = $products->where('new_price', '<=', $request->max_price);
        }

        $selectedChildcategories = $request->input('childcategory', []);
        $products = $products->when($selectedChildcategories, function ($query) use ($selectedChildcategories) {
            return $query->whereHas('childcategory', function ($subQuery) use ($selectedChildcategories) {
                $subQuery->whereIn('id', $selectedChildcategories);
            });
        });

        $products = $products->paginate(24);
        $impproducts = Product::where(['status' => 1, 'topsale' => 1])
            ->with('image')
            ->limit(6)
            ->select('id', 'name', 'slug')
            ->get();

        return view('frontEnd.layouts.pages.subcategory', compact('subcategory', 'products', 'impproducts', 'childcategories', 'max_price', 'min_price', 'soldShow'));
    }
    // public function All_books($slug, Request $request)
    // {
    //     $soldShow = $request->sold=='show'?true:false;
    //     $category = Category::where(['slug' => $slug, 'status' => 1])->first();
    //     $products = Product::where(['status' => 1, 'category_id' => $category->id])
    //         ->select('id', 'name', 'slug', 'new_price', 'old_price', 'category_id', 'sold', 'stock');
    //     $subcategories = Subcategory::where('category_id', $category->id)->get();

    //     if ($request->sort == 1) {
    //         $products = $products->orderBy('created_at', 'desc');
    //     } elseif ($request->sort == 2) {
    //         $products = $products->orderBy('created_at', 'asc');
    //     } elseif ($request->sort == 3) {
    //         $products = $products->orderBy('new_price', 'desc');
    //     } elseif ($request->sort == 4) {
    //         $products = $products->orderBy('new_price', 'asc');
    //     } elseif ($request->sort == 5) {
    //         $products = $products->orderBy('name', 'asc');
    //     } elseif ($request->sort == 6) {
    //         $products = $products->orderBy('name', 'desc');
    //     } else {
    //         $products = $products->latest();
    //     }

    //     $min_price = $products->min('new_price');
    //     $max_price = $products->max('new_price');
    //     if ($request->min_price && $request->max_price) {
    //         $products = $products->where('new_price', '>=', $request->min_price);
    //         $products = $products->where('new_price', '<=', $request->max_price);
    //     }

    //     $selectedSubcategories = $request->input('subcategory', []);
    //     $products = $products->when($selectedSubcategories, function ($query) use ($selectedSubcategories) {
    //         return $query->whereHas('subcategory', function ($subQuery) use ($selectedSubcategories) {
    //             $subQuery->whereIn('id', $selectedSubcategories);
    //         });
    //     });

    //     $products = $products->paginate(24);
    //     return view('frontEnd.layouts.pages.category', compact('category', 'products', 'subcategories', 'min_price', 'max_price', 'soldShow'));
    // }

    public function products($slug, Request $request)
    {
        $soldShow = $request->sold == 'show' ? true : false;
        $childcategory = Childcategory::where(['slug' => $slug, 'status' => 1])->first();
        $childcategories = Childcategory::where('subcategory_id', $childcategory->subcategory_id)->get();
        $products = Product::where(['status' => 1, 'childcategory_id' => $childcategory->id])->with('category')
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'category_id', 'subcategory_id', 'childcategory_id', 'sold', 'stock');

        if ($request->sort == 1) {
            $products = $products->orderBy('created_at', 'desc');
        } elseif ($request->sort == 2) {
            $products = $products->orderBy('created_at', 'asc');
        } elseif ($request->sort == 3) {
            $products = $products->orderBy('new_price', 'desc');
        } elseif ($request->sort == 4) {
            $products = $products->orderBy('new_price', 'asc');
        } elseif ($request->sort == 5) {
            $products = $products->orderBy('name', 'asc');
        } elseif ($request->sort == 6) {
            $products = $products->orderBy('name', 'desc');
        } else {
            $products = $products->latest();
        }

        $min_price = $products->min('new_price');
        $max_price = $products->max('new_price');
        if ($request->min_price && $request->max_price) {
            $products = $products->where('new_price', '>=', $request->min_price);
            $products = $products->where('new_price', '<=', $request->max_price);
        }

        $products = $products->paginate(24);
        $impproducts = Product::where(['status' => 1, 'topsale' => 1])
            ->with('image')
            ->limit(6)
            ->select('id', 'name', 'slug', 'stock')
            ->get();

        return view('frontEnd.layouts.pages.childcategory', compact('childcategory', 'products', 'impproducts', 'min_price', 'max_price', 'childcategories', 'soldShow'));
    }
    public function details($slug)
    {
        $details = Product::where(['slug' => $slug, 'status' => 1])
            ->with([
                'image',
                'images',
                'category',
                'subcategory',
                'childcategory',
                'variantPrices.color',
                'variantPrices.size'
            ])
            ->firstOrFail();

        $products = Product::where(['category_id' => $details->category_id, 'status' => 1])
            ->with('image')
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'stock')
            ->get();

        $shippingcharge = ShippingCharge::where('status', 1)->get();
        $reviews = Review::where('product_id', $details->id)
            ->where('status', 'active')
            ->latest()
            ->get();

        $productcolors = Productcolor::where('product_id', $details->id)->with('color')->get();
        $productsizes  = Productsize::where('product_id', $details->id)->with('size')->get();

        //Save to Log
        $newViewDetailLog = new ViewDetailLog();
        $newViewDetailLog->product_id =  $details->id;
        $newViewDetailLog->save();

        return view('frontEnd.layouts.pages.details', compact(
            'details',
            'products',
            'shippingcharge',
            'productcolors',
            'productsizes',
            'reviews'
        ));
    }

    public function quickview(Request $request)
    {
        $data['data'] = Product::where(['id' => $request->id, 'status' => 1])->with('images')->withCount('reviews')->first();
        $data = view('frontEnd.layouts.ajax.quickview', $data)->render();
        if ($data != '') {
            echo $data;
        }
    }

    public function livesearch(Request $request)
    {
        $products = Product::select('id', 'name', 'slug', 'new_price', 'old_price', 'stock')
            ->where('status', 1)
            ->with('image');
        if ($request->keyword) {
            $products = $products->where('name', 'LIKE', '%' . $request->keyword . "%");
        }
        if ($request->category) {
            $products = $products->where('category_id', $request->category);
        }
        $products = $products->get();

        if (empty($request->category) && empty($request->keyword)) {
            $products = [];
        }
        return view('frontEnd.layouts.ajax.search', compact('products'));
    }

    public function search(Request $request)
    {
        $products = Product::select('id', 'name', 'slug', 'new_price', 'old_price', 'stock')
            ->where('status', 1)
            ->with('image');
        if ($request->keyword) {
            $products = $products->where('name', 'LIKE', '%' . $request->keyword . "%");
        }
        if ($request->category) {
            $products = $products->where('category_id', $request->category);
        }
        $products = $products->paginate(36);
        $keyword = $request->keyword;
        return view('frontEnd.layouts.pages.search', compact('products', 'keyword'));
    }

    public function shipping_charge(Request $request)
    {
        $shipping = ShippingCharge::where(['id' => $request->id])->first();
        Session::put('shipping', $shipping->amount);
        return view('frontEnd.layouts.ajax.cart');
    }

    public function contact()
    {
        $contact = Contact::where('status', 1)->first();
        $cmnmenu = CreatePage::where('status', 1)->get();

        return view('frontEnd.layouts.pages.contact', compact('contact', 'cmnmenu'));
    }

    public function contactStore(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'required|numeric',
            'email'   => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        \App\Models\Contact::create([
            'name'    => $request->name,
            'mobile'  => $request->phone,
            'email'   => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        $adminEmail = 'admin@example.com';
        try {
            Mail::to($adminEmail)->send(new ContactMail($request->all()));
        } catch (\Exception $e) {
            Log::error('Email send failed: ' . $e->getMessage());
        }

        Toastr::success('✅ আপনার বার্তাটি সফলভাবে পাঠানো হয়েছে!', 'Success');
        return back();
    }

    public function page($slug)
    {
        $page = CreatePage::where('slug', $slug)->firstOrFail();
        return view('frontEnd.layouts.pages.page', compact('page'));
    }

    public function districts(Request $request)
    {
        $areas = District::where(['district' => $request->id])->pluck('area_name', 'id');
        return response()->json($areas);
    }

    public function campaign($slug)
    {
        $campaign_data = Campaign::where('slug', $slug)->with('images')->first();

        $products = Product::whereIn('id', function ($query) use ($campaign_data) {
            $query->select('product_id')
                ->from('campaign_product')
                ->where('campaign_id', $campaign_data->id);
        })->orWhere('id', $campaign_data->product_id)
            ->where('status', 1)
            ->with('image')
            ->get();

        Cart::instance('shopping')->destroy();
        $cart_count = Cart::instance('shopping')->count();
        $product = $products->first();
        if ($cart_count == 0 && $product) {
            Cart::instance('shopping')->add([
                'id'   => $product->id,
                'name' => $product->name,
                'qty'  => 1,
                'price' => $product->new_price,
                'options' => [
                    'slug'           => $product->slug,
                    'image'          => $product->image->image,
                    'old_price'      => $product->old_price,
                    'purchase_price' => $product->purchase_price,
                ],
            ]);
        }

        $shippingcharge = ShippingCharge::where('status', 1)->get();
        $select_charge  = ShippingCharge::where('status', 1)->first();
        if ($select_charge) {
            Session::put('shipping', $select_charge->amount);
        }

        return view('frontEnd.layouts.pages.campaign.campaign', compact('campaign_data', 'products', 'shippingcharge'));
    }

    public function payment_success(Request $request)
    {
        $order_id = $request->order_id;
        $shurjopay_service = new ShurjopayController();
        $json = $shurjopay_service->verify($order_id);
        $data = json_decode($json);

        if ($data[0]->sp_code != 1000) {
            Toastr::error('Your payment failed, try again', 'Oops!');
            return redirect()->route('home');
        }

        if ($data[0]->value1 == 'customer_payment') {
            $customer = Customer::find(Auth::guard('customer')->user()->id);

            $order = new Order();
            $order->invoice_id   = $data[0]->id;
            $order->amount       = $data[0]->amount;
            $order->customer_id  = Auth::guard('customer')->user()->id;
            $order->order_status = $data[0]->bank_status;
            $order->save();

            $payment = new Payment();
            $payment->order_id       = $order->id;
            $payment->customer_id    = Auth::guard('customer')->user()->id;
            $payment->payment_method = 'shurjopay';
            $payment->amount         = $order->amount;
            $payment->trx_id         = $data[0]->bank_trx_id;
            $payment->sender_number  = $data[0]->phone_no;
            $payment->payment_status = 'paid';
            $payment->save();

            // Order details + stock update helper
            OrderHelper::saveOrderDetails($order);

            Cart::instance('shopping')->destroy();
            Toastr::success('Thanks, Your payment send successfully', 'Success!');
            return redirect()->route('home');
        }

        Toastr::error('Something wrong, please try again', 'Error!');
        return redirect()->route('home');
    }

    public function payment_cancel(Request $request)
    {
        $order_id = $request->order_id;
        $shurjopay_service = new ShurjopayController();
        $json = $shurjopay_service->verify($order_id);
        $data = json_decode($json);

        Toastr::error('Your payment cancelled', 'Cancelled!');
        return redirect()->route('home');
    }

    public function offers()
    {
        return view('frontEnd.layouts.pages.offers');
    }

    /**
     * ✅ Helper: প্রোডাক্টের stock কলাম থেকে available স্টক বের করবে
     * products টেবিলে stock / qty / quantity – যেটা আছে সেটাই ব্যবহার করবে
     */
    protected function getAvailableStock(Product $product)
    {
        if (isset($product->stock)) {
            return (int) $product->stock;
        }

        if (isset($product->qty)) {
            return (int) $product->qty;
        }

        if (isset($product->quantity)) {
            return (int) $product->quantity;
        }

        // কোনো stock-সংক্রান্ত কলাম না থাকলে null রিটার্ন করবে
        return null;
    }

    public function switchLanguage($locale)
    {
        // Validate and set default
        if (!in_array($locale, ['en', 'bn'])) {
            $locale = 'en';
        }

        // Save to session
        Session::put('locale', $locale);
        
        // Save to cookie (30 days)
        Cookie::queue('locale', $locale, 60 * 24 * 30);
        
        // Set locale for current request
        app()->setLocale($locale);

        // Reload current page with selected language
        return redirect()->back();
    }
}
