<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Package;
use App\Models\Product;
use Toastr;
use Image;
use File;
use Str;
use DB;

class PackageController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:package-list|package-create|package-edit|package-delete', ['only' => ['index','show']]);
        $this->middleware('permission:package-create', ['only' => ['create','store']]);
        $this->middleware('permission:package-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:package-delete', ['only' => ['destroy']]);
    }

    // ================================
    // INDEX
    // ================================
    public function index(Request $request)
    {
        $query = Package::orderBy('id','DESC');

        if ($request->keyword) {
            $query->where('name', 'LIKE', '%' . $request->keyword . "%");
        }

        $data = $query->paginate(50);
        return view('backEnd.package.index', compact('data'));
    }

    // ================================
    // CREATE
    // ================================
    public function create()
    {
        $products = Product::where('status', 1)->select('id', 'name', 'slug', 'new_price')->orderBy('name')->get();
        return view('backEnd.package.create', compact('products'));
    }

    // ================================
    // STORE
    // ================================
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'package_price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'status' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        /* ========= Image Upload ========= */
        $image = $request->file('image');
        $imageUrl = null;

        if ($image) {
            $name = time().'-'.$image->getClientOriginalName();
            $name = preg_replace('"\.(jpg|jpeg|png|webp)$"', '.webp', $name);
            $name = strtolower(preg_replace('/\s+/', '-', $name));

            $uploadpath = 'public/uploads/package/';
            if (!File::isDirectory($uploadpath)) {
                File::makeDirectory($uploadpath, 0775, true, true);
            }

            $imageUrl = $uploadpath.$name;

            $img = Image::make($image->getRealPath());
            $img->encode('webp', 90);
            $width  = "";
            $height = "";
            $img->height() > $img->width() ? $width = null : $height = null;
            $img->resize($width, $height, function ($constraint) {
                $constraint->aspectRatio();
            });
            $img->save($imageUrl);
        }

        /* ========= Input Prepare ========= */
        $input = $request->all();

        // Generate slug
        $slug = strtolower(preg_replace('/\s+/', '-', $request->name));
        $slug = str_replace('/', '', $slug);
        $slug = preg_replace('/[^a-z0-9\-]/', '', $slug);
        
        // Ensure unique slug
        $originalSlug = $slug;
        $counter = 1;
        while (Package::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        $input['slug'] = $slug;
        $input['image'] = $imageUrl;
        $input['status'] = $request->status ? 1 : 0;
        $input['short_description'] = $request->short_description ?? null;

        $package = Package::create($input);

        // Attach products if provided
        if ($request->has('products') && is_array($request->products)) {
            $syncData = [];
            foreach ($request->products as $index => $productId) {
                if ($productId) {
                    $syncData[$productId] = ['sort_order' => $index + 1];
                }
            }
            $package->products()->sync($syncData);
        }

        Toastr::success('Success','Package created successfully');
        return redirect()->route('packages.index');
    }

    // ================================
    // EDIT
    // ================================
    public function edit($id)
    {
        $edit_data = Package::with('products')->findOrFail($id);
        $products = Product::where('status', 1)->select('id', 'name', 'slug', 'new_price')->orderBy('name')->get();
        return view('backEnd.package.edit', compact('edit_data', 'products'));
    }

    // ================================
    // UPDATE
    // ================================
    public function update(Request $request)
    {
        $this->validate($request, [
            'id' => 'required|exists:packages,id',
            'name' => 'required',
            'package_price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $update_data = Package::findOrFail($request->id);
        $input = $request->all();

        /* ========= Image Update ========= */
        $image = $request->file('image');
        if ($image) {
            $name = time().'-'.$image->getClientOriginalName();
            $name = preg_replace('"\.(jpg|jpeg|png|webp)$"', '.webp', $name);
            $name = strtolower(preg_replace('/\s+/', '-', $name));

            $uploadpath = 'public/uploads/package/';
            if (!File::isDirectory($uploadpath)) {
                File::makeDirectory($uploadpath, 0775, true, true);
            }

            $imageUrl = $uploadpath.$name;

            $img = Image::make($image->getRealPath());
            $img->encode('webp', 90);
            $width  = "";
            $height = "";
            $img->height() > $img->width() ? $width = null : $height = null;
            $img->resize($width, $height, function ($constraint) {
                $constraint->aspectRatio();
            });
            $img->save($imageUrl);

            // Delete old image
            if ($update_data->image && File::exists($update_data->image)) {
                File::delete($update_data->image);
            }

            $input['image'] = $imageUrl;
        } else {
            $input['image'] = $update_data->image;
        }

        /* ========= Slug Update (only if name changed) ========= */
        if ($update_data->name != $request->name) {
            $slug = strtolower(preg_replace('/\s+/', '-', $request->name));
            $slug = str_replace('/', '', $slug);
            $slug = preg_replace('/[^a-z0-9\-]/', '', $slug);
            
            // Ensure unique slug
            $originalSlug = $slug;
            $counter = 1;
            while (Package::where('slug', $slug)->where('id', '!=', $request->id)->exists()) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }

            $input['slug'] = $slug;
        }

        $input['status'] = $request->status ? 1 : 0;
        $input['short_description'] = $request->short_description ?? null;

        $update_data->update($input);

        // Sync products
        if ($request->has('products') && is_array($request->products)) {
            $syncData = [];
            foreach ($request->products as $index => $productId) {
                if ($productId) {
                    $syncData[$productId] = ['sort_order' => $index + 1];
                }
            }
            $update_data->products()->sync($syncData);
        } else {
            // If no products selected, detach all
            $update_data->products()->detach();
        }

        Toastr::success('Success','Package updated successfully');
        return redirect()->route('packages.index');
    }

    // ================================
    // INACTIVE
    // ================================
    public function inactive(Request $request)
    {
        $inactive = Package::findOrFail($request->hidden_id);
        $inactive->status = 0;
        $inactive->save();

        Toastr::success('Success','Package inactive successfully');
        return redirect()->back();
    }

    // ================================
    // ACTIVE
    // ================================
    public function active(Request $request)
    {
        $active = Package::findOrFail($request->hidden_id);
        $active->status = 1;
        $active->save();

        Toastr::success('Success','Package active successfully');
        return redirect()->back();
    }

    // ================================
    // DESTROY
    // ================================
    public function destroy(Request $request)
    {
        $delete_data = Package::findOrFail($request->hidden_id);

        if ($delete_data) {
            // Delete image
            if ($delete_data->image && File::exists($delete_data->image)) {
                File::delete($delete_data->image);
            }
            
            // Detach all products (cascade delete will handle pivot table)
            $delete_data->products()->detach();
            
            $delete_data->delete();
        }

        Toastr::success('Success','Package deleted successfully');
        return redirect()->back();
    }

    // ================================
    // MANAGE PRODUCTS
    // ================================
    public function manageProducts($id)
    {
        $package = Package::with('products')->findOrFail($id);
        $products = Product::where('status', 1)
            ->select('id', 'name', 'slug', 'new_price', 'old_price')
            ->orderBy('name')
            ->get();
        
        return view('backEnd.package.manage-products', compact('package', 'products'));
    }

    // ================================
    // SYNC PRODUCTS
    // ================================
    public function syncProducts(Request $request, $id)
    {
        $this->validate($request, [
            'products' => 'nullable|array',
            'products.*' => 'exists:products,id',
            'sort_orders' => 'nullable|array',
        ]);

        $package = Package::findOrFail($id);

        if ($request->has('products') && is_array($request->products)) {
            $syncData = [];
            foreach ($request->products as $index => $productId) {
                if ($productId) {
                    $sortOrder = isset($request->sort_orders[$index]) ? (int)$request->sort_orders[$index] : ($index + 1);
                    $syncData[$productId] = ['sort_order' => $sortOrder];
                }
            }
            $package->products()->sync($syncData);
        } else {
            $package->products()->detach();
        }

        Toastr::success('Success','Products updated successfully');
        return redirect()->route('packages.index');
    }
}

