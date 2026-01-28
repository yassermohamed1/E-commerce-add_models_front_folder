<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{

    public function index()
    {
        $orders = Order::all();
        return view('admin.order.list', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('products', 'billingAddress', 'shippingAddress');
        return view('admin.order.details', compact('order'));
    }


    public function track(Order $order)
    {
        return view('admin.order.track', compact('order'));
    }
}
