@extends('backEnd.layouts.master')
@section('title','Manage Package Products')
@section('css')
<link href="{{asset('public/backEnd')}}/assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
@endsection
@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <a href="{{route('packages.index')}}" class="btn btn-primary rounded-pill">Back to Packages</a>
                </div>
                <h4 class="page-title">Manage Products for: {{$package->name}}</h4>
            </div>
        </div>
    </div>       
    <!-- end page title --> 
   <div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card">
            <div class="card-body">
                <form action="{{route('packages.sync-products', $package->id)}}" method="POST" id="manageProductsForm">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Select Products (Books)</label>
                        <select class="form-control select2-multiple" name="products[]" id="products" multiple="multiple" data-placeholder="Choose products...">
                            @php
                                $selectedProductIds = $package->products->pluck('id')->toArray();
                            @endphp
                            @foreach($products as $product)
                                <option value="{{$product->id}}" {{ in_array($product->id, $selectedProductIds) ? 'selected' : '' }}>
                                    {{$product->name}} - ৳{{number_format($product->new_price, 2)}}
                                </option>
                            @endforeach
                        </select>
                        <small class="form-text text-muted">Select multiple products to include in this package</small>
                    </div>

                    <div class="mb-3">
                        <h5>Current Products in Package</h5>
                        @if($package->products->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>SL</th>
                                            <th>Product Name</th>
                                            <th>Price</th>
                                            <th>Sort Order</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($package->products as $index => $product)
                                            <tr>
                                                <td>{{$loop->iteration}}</td>
                                                <td>{{$product->name}}</td>
                                                <td>৳{{number_format($product->new_price, 2)}}</td>
                                                <td>{{$product->pivot->sort_order ?? ($index + 1)}}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted">No products added to this package yet.</p>
                        @endif
                    </div>

                    <div class="mb-3">
                        <button type="submit" class="btn btn-success">Update Products</button>
                        <a href="{{route('packages.index')}}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>

            </div> <!-- end card-body-->
        </div> <!-- end card-->
    </div> <!-- end col-->
   </div>
</div>
@endsection


@section('script')
<script src="{{asset('public/backEnd/')}}/assets/libs/select2/js/select2.min.js"></script>
<script src="{{asset('public/backEnd/')}}/assets/js/pages/form-advanced.init.js"></script>

<script>
    $(document).ready(function(){
        // Initialize Select2
        $('.select2-multiple').select2({
            width: '100%'
        });
    });
</script>
@endsection

