@section('title', $title)
@section('description', $description)
@extends('layout.app')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-main">
                    <h4 class="text-capitalize breadcrumb-title">Edit Product</h4>
                    <div class="breadcrumb-action justify-content-center flex-wrap">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('getallproducts') }}"><i class="las la-home"></i>Products</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Edit</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-element">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card card-default card-md mb-4">
                        <div class="card-header">
                            <h6>Product Details: {{ $product->name }}</h6>
                        </div>
                        <div class="card-body pb-md-50">
                            <form action="{{ route('product.update', $product->slug) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="row mx-n15">
                                    <div class="col-md-6 mb-20 px-15">
                                        <label for="name" class="il-gray fs-14 fw-500 align-center mb-10">Product Name</label>
                                        <input type="text" class="form-control ih-medium ip-light radius-xs b-light @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $product->name) }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-20 px-15">
                                        <label for="slug" class="il-gray fs-14 fw-500 align-center mb-10">Slug</label>
                                        <input type="text" class="form-control ih-medium ip-light radius-xs b-light @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug', $product->slug) }}" required readonly>
                                        @error('slug')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mx-n15">
                                    <div class="col-md-6 mb-20 px-15">
                                        <label for="category_id" class="il-gray fs-14 fw-500 align-center mb-10">Category</label>
                                        <select class="form-control ih-medium ip-light radius-xs b-light @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                                            <option value="">Select Category</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('category_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-20 px-15">
                                        <label for="sub_category_id" class="il-gray fs-14 fw-500 align-center mb-10">Sub Category</label>
                                        <select class="form-control ih-medium ip-light radius-xs b-light @error('sub_category_id') is-invalid @enderror" id="sub_category_id" name="sub_category_id" required>
                                            <option value="">Select Sub Category</option>
                                            @foreach($subCategories as $subCategory)
                                                <option value="{{ $subCategory->id }}" {{ old('sub_category_id', $product->sub_category_id) == $subCategory->id ? 'selected' : '' }}>{{ $subCategory->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('sub_category_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mx-n15">
                                    <div class="col-md-4 mb-20 px-15">
                                        <label for="sku" class="il-gray fs-14 fw-500 align-center mb-10">SKU</label>
                                        <input type="text" class="form-control ih-medium ip-light radius-xs b-light @error('sku') is-invalid @enderror" id="sku" name="sku" value="{{ old('sku', $product->sku) }}" required>
                                        @error('sku')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-20 px-15">
                                        <label for="price" class="il-gray fs-14 fw-500 align-center mb-10">Price</label>
                                        <input type="number" step="0.01" class="form-control ih-medium ip-light radius-xs b-light @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', $product->price) }}" required>
                                        @error('price')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-20 px-15">
                                        <label for="discount_price" class="il-gray fs-14 fw-500 align-center mb-10">Discount Price</label>
                                        <input type="number" step="0.01" class="form-control ih-medium ip-light radius-xs b-light @error('discount_price') is-invalid @enderror" id="discount_price" name="discount_price" value="{{ old('discount_price', $product->discount_price) }}">
                                        @error('discount_price')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mx-n15">
                                    <div class="col-md-4 mb-20 px-15">
                                        <label for="stock" class="il-gray fs-14 fw-500 align-center mb-10">Stock</label>
                                        <input type="number" class="form-control ih-medium ip-light radius-xs b-light @error('stock') is-invalid @enderror" id="stock" name="stock" value="{{ old('stock', $product->stock) }}" required>
                                        @error('stock')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-20 px-15">
                                        <label class="il-gray fs-14 fw-500 align-center mb-10">Status</label>
                                        <div class="d-flex align-items-center">
                                            <div class="radio-theme-default custom-radio me-3">
                                                <input class="radio" type="radio" name="status" value="1" id="status_active" {{ old('status', $product->status) == '1' ? 'checked' : '' }}>
                                                <label for="status_active"><span class="radio-text">Active</span></label>
                                            </div>
                                            <div class="radio-theme-default custom-radio">
                                                <input class="radio" type="radio" name="status" value="0" id="status_inactive" {{ old('status', $product->status) == '0' ? 'checked' : '' }}>
                                                <label for="status_inactive"><span class="radio-text">Inactive</span></label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-20 px-15">
                                        <label class="il-gray fs-14 fw-500 align-center mb-10">Featured</label>
                                        <div class="d-flex align-items-center">
                                            <div class="radio-theme-default custom-radio me-3">
                                                <input class="radio" type="radio" name="featured" value="1" id="featured_yes" {{ old('featured', $product->featured) == '1' ? 'checked' : '' }}>
                                                <label for="featured_yes"><span class="radio-text">Yes</span></label>
                                            </div>
                                            <div class="radio-theme-default custom-radio">
                                                <input class="radio" type="radio" name="featured" value="0" id="featured_no" {{ old('featured', $product->featured) == '0' ? 'checked' : '' }}>
                                                <label for="featured_no"><span class="radio-text">No</span></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mx-n15">
                                    <div class="col-md-12 mb-20 px-15">
                                        <label for="short_description" class="il-gray fs-14 fw-500 align-center mb-10">Short Description</label>
                                        <textarea class="form-control ip-light radius-xs b-light @error('short_description') is-invalid @enderror" id="short_description" name="short_description" rows="3">{{ old('short_description', $product->short_description) }}</textarea>
                                        @error('short_description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mx-n15">
                                    <div class="col-md-12 mb-20 px-15">
                                        <label for="long_description" class="il-gray fs-14 fw-500 align-center mb-10">Long Description</label>
                                        <textarea class="form-control ip-light radius-xs b-light @error('long_description') is-invalid @enderror" id="long_description" name="long_description" rows="5">{{ old('long_description', $product->long_description) }}</textarea>
                                        @error('long_description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button class="btn btn-primary px-30" type="submit">Update Product</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
