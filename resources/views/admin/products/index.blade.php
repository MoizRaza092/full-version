@extends('layout.app')
@section('title', $title)
@section('description', $description)
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-main">
                    <h4 class="text-capitalize breadcrumb-title">Products Management</h4>
                    <div class="breadcrumb-action justify-content-center flex-wrap">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="las la-home"></i>Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Product management</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12 mb-30">
                <div class="support-ticket-system support-ticket-system--search">
                    <div class="breadcrumb-main m-0 breadcrumb-main--table justify-content-sm-between ">
                        <div class=" d-flex flex-wrap justify-content-center breadcrumb-main__wrapper">
                            <div
                                class="d-flex align-items-center ticket__title justify-content-center me-md-25 mb-md-0 mb-20">
                                <h4 class="text-capitalize fw-500 breadcrumb-title">Manage all Products</h4>
                            </div>
                        </div>
                        <div class="action-btn d-flex align-items-center">
                            <a href="{{ route('product.create') }}" class="btn btn-primary me-5">
                                <i class="las la-plus display-3"></i> Add New
                            </a>
                            <a href="#" class="btn btn-primary">
                                Export
                                <i class="las la-angle-down"></i>
                            </a>
                        </div>
                    </div>
                    <div
                        class="support-form datatable-support-form d-flex justify-content-xxl-between justify-content-center align-items-center flex-wrap">
                        <div class="support-form__input">
                            <div class="d-flex flex-wrap">
                                <div class="support-form__input-id">
                                    <label>Id:</label>
                                    <div class="dm-select ">
                                        <select name="select-search" class="select-search form-control ">
                                            <option value="01">All</option>
                                            <option value="02">Option 2</option>
                                            <option value="03">Option 3</option>
                                            <option value="04">Option 4</option>
                                            <option value="05">Option 5</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="support-form__input-status">
                                    <label>status:</label>
                                    <div class="dm-select ">
                                        <select name="select-search" class="select-search form-control ">
                                            <option value="01">All</option>
                                            <option value="02">Option 2</option>
                                            <option value="03">Option 3</option>
                                            <option value="04">Option 4</option>
                                            <option value="05">Option 5</option>
                                        </select>
                                    </div>
                                </div>
                                <button class="support-form__input-button">search</button>
                            </div>
                        </div>
                        <div class="support-form__search">
                            <div class="support-order-search">
                                <form action="/" class="support-order-search__form">
                                    <img src="{{ asset('assets/img/svg/search.svg') }}" alt="search" class="svg">
                                    <input class="form-control border-0 box-shadow-none" type="search" placeholder="Search"
                                        aria-label="Search">
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="userDatatable userDatatable--ticket userDatatable--ticket--2 mt-1">
                        <div class="table-responsive">
                            <table class="table mb-0 table-borderless">
                                <thead>
                                    <tr class="userDatatable-header">
                                        <th>
                                            <span class="userDatatable-title">ID</span>
                                        </th>
                                        <th>
                                            <span class="userDatatable-title">Category_name</span>
                                        </th>
                                        <th>
                                            <span class="userDatatable-title">sub_category_name</span>
                                        </th>
                                        <th>
                                            <span class="userDatatable-title">name</span>
                                        </th>
                                        <th>
                                            <span class="userDatatable-title">slug</span>
                                        </th>
                                        <th>
                                            <span class="userDatatable-title">sku</span>
                                        </th>
                                        <th>
                                            <span class="userDatatable-title">price</span>
                                        </th>
                                        <th>
                                            <span class="userDatatable-title">discount_price</span>
                                        </th>
                                        <th>
                                            <span class="userDatatable-title">stock</span>
                                        </th>
                                        <th>
                                            <span class="userDatatable-title">status</span>
                                        </th>
                                        <th>
                                            <span class="userDatatable-title">featured</span>
                                        </th>
                                        <th class="actions">
                                            <span class="userDatatable-title">Actions</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($products as $product)
                                        <tr>
                                            <td>{{ $product->id }}</td>
                                            <td>
                                                <div class="d-flex">
                                                    <div class="userDatatable-inline-title">
                                                        <a href="#" class="text-dark fw-500">
                                                            <h6>{{ $product->category->name }}</h6>
                                                        </a>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="userDatatable-content--subject">
                                                    {{ $product->subcategory->name }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="userDatatable-content--subject">
                                                    {{ $product->name }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="userDatatable-content--priority">
                                                    {{ $product->slug }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="userDatatable-content--priority">
                                                    {{ $product->sku }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="userDatatable-content d-inline-block">
                                                    <span
                                                        class="bg-opacity-success  color-success userDatatable-content-status active">{{ $product->status }}</span>
                                                </div>
                                            </td>
                                            <td>
                                                <ul class="orderDatatable_actions mb-0 d-flex flex-wrap">
                                                    <li>
                                                        <a href="#" class="view">
                                                            <i class="uil uil-eye"></i>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('product.edit', $product->slug) }}" class="edit">
                                                            <i class="uil uil-edit"></i>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <form action="{{ route('product.delete', $product->slug) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="remove border-0 bg-transparent p-0">
                                                                <i class="las la-trash-alt"></i>
                                                            </button>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </td>
                                        </tr>

                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-end pt-30">
                            <nav class="dm-page ">
                                <ul class="dm-pagination d-flex">
                                    <li class="dm-pagination__item">
                                        <a href="#" class="dm-pagination__link pagination-control"><span
                                                class="la la-angle-left"></span></a>
                                        <a href="#" class="dm-pagination__link"><span
                                                class="page-number">1</span></a>
                                        <a href="#" class="dm-pagination__link active"><span
                                                class="page-number">2</span></a>
                                        <a href="#" class="dm-pagination__link"><span
                                                class="page-number">3</span></a>
                                        <a href="#" class="dm-pagination__link pagination-control"><span
                                                class="page-number">...</span></a>
                                        <a href="#" class="dm-pagination__link"><span
                                                class="page-number">12</span></a>
                                        <a href="#" class="dm-pagination__link pagination-control"><span
                                                class="la la-angle-right"></span></a>
                                        <a href="#" class="dm-pagination__option">
                                        </a>
                                    </li>
                                    <li class="dm-pagination__item">
                                        <div class="paging-option">
                                            <select name="page-number" class="page-selection">
                                                <option value="20">20/page</option>
                                                <option value="40">40/page</option>
                                                <option value="60">60/page</option>
                                            </select>
                                        </div>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
