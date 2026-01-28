@extends('layouts.admin')

@section('content')
<div class="page-body">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card card-table">
                    <div class="card-body">

                        <div class="title-header option-title d-flex justify-content-between align-items-center">
                            <h5>{{ $category->name }}</h5>

                            <a href="{{ route('products.create') }}"
                                class="btn btn-theme d-flex align-items-center">
                                <i data-feather="plus-square"></i>
                                <span class="ms-1">Add New</span>
                            </a>
                        </div>

                        <div class="table-responsive product-table mt-3">
                            <table class="table all-package theme-table">
                                <thead>
                                    <tr>

                                        <th>Name</th>
                                        <th>Description</th>
                                        <th>Price</th>
                                        <th>Quantity</th>

                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($products as $product)
                                    <tr>


                                        <td>{{ $product->name }}</td>
                                        <td>{{ Str::limit($product->description, 40) }}</td>
                                        <td>{{ $product->price }}</td>
                                        <td>{{ $product->quantity }}</td>

                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center">
                                            No products found
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>

                        </div>



                    </div>
                </div>
            </div>
        </div>
        {{$products->links()}}
    </div>
</div>
@endsection