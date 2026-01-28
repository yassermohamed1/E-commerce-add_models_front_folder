@extends('layouts.admin')

@section('content')



<div class="page-body">
    <!-- All Products Table Start -->
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card card-table">
                    <div class="card-body">
                        <div class="title-header option-title">
                            <h5>All Products</h5>
                            <form class="d-inline-flex">
                                <a href="{{ route('products.create')}}"
                                    class="align-items-center btn btn-theme d-flex">
                                    <i data-feather="plus-square"></i>Add New
                                </a>
                            </form>
                        </div>

                        <div class="table-responsive product-table">
                            <div>
                                <table class="table all-package theme-table" id="table_id">
                                    <thead>
                                        <tr>

                                            <th>#Order</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th>Action</th>
                                        </tr>

                                    </thead>

                                    <tbody>
                                        @forelse ($orders as $order)
                                        <tr>
                                            <td>#{{ $order->number }}</td>
                                            <td>{{ $order->total ?? 0 }} EGP</td>
                                            <td><span class="badge bg-info">{{ ucfirst($order->status) }}</span></td>
                                            <td>{{ $order->created_at?->format('d M Y') ?? 'Not available' }}</td>

                                            <td>
                                                <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-primary">Details</a>
                                                <a href="{{ route('orders.track', $order) }}" class="btn btn-sm btn-success">Track</a>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="5">No orders found</td>
                                        </tr>
                                        @endforelse
                                    </tbody>

                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- All Products Table Ends-->

</div>


@endsection