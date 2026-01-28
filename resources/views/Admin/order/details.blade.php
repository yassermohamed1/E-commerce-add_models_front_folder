@extends('layouts.admin')
@section('content')
<div class="container">
    <h2>🧾 Order #{{ $order->number }}</h2>

    <div class="mb-3">
        <strong>Status:</strong> {{ ucfirst($order->status) }} <br>
        <strong>Total:</strong> {{ $order->total ?? 0 }} EGP
    </div>

    <h4>Products</h4>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->products as $item)
            <tr>
                <td>{{ $item->product->name ?? $item->name }}</td>
                <td>{{ $item->price }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ $item->subtotal }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h4>Addresses</h4>
    <p><strong>Billing:</strong> {{ $order->billingAddress->full_name ?? '' }}, {{ $order->billingAddress->street_address ?? '' }}</p>
    <p><strong>Shipping:</strong> {{ $order->shippingAddress->full_name ?? '' }}, {{ $order->shippingAddress->street_address ?? '' }}</p>

    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Back</a>
    <a href="{{ route('orders.track', $order) }}" class="btn btn-success">Track Order</a>
</div>
@endsection