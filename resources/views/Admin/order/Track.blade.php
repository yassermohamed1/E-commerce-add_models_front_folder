@extends('layouts.admin')
@section('content')
<div class="container">
    <h2> Track Order #{{ $order->number }}</h2>

    <ul class="list-group mt-4">
        <li class="list-group-item {{ $order->status == 'pending' ? 'active' : '' }}">🕒 Pending</li>
        <li class="list-group-item {{ $order->status == 'processing' ? 'active' : '' }}">⚙️ Processing</li>
        <li class="list-group-item {{ $order->status == 'delivering' ? 'active' : '' }}">🚚 Delivering</li>
        <li class="list-group-item {{ $order->status == 'completed' ? 'active' : '' }}">✅ Completed</li>
        <li class="list-group-item {{ $order->status == 'cancelled' ? 'active' : '' }}">❌ Cancelled</li>
    </ul>

    <div class="mt-4">
        <strong>Current Status:</strong>
        <span class="badge bg-primary">{{ ucfirst($order->status) }}</span>
    </div>

    <a href="{{ route('orders.index') }}" class="btn btn-secondary mt-3">Back to Orders</a>
</div>
@endsection