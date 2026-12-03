@extends('layouts.store')
@section('title', 'Order received | Warah')
@section('content')
<section class="store-page text-center"><span class="warah-kicker">THANK YOU</span><h1>Your order is with us.</h1><p class="store-description mx-auto">Order <strong>{{ $order->order_number }}</strong> has been received. We will contact you at {{ $order->phone }} to confirm delivery.</p><p class="store-price">Total: ৳{{ number_format($order->total) }} · Cash on delivery</p><a class="store-btn d-inline-block mt-3" href="{{ route('store.products') }}">CONTINUE EXPLORING</a></section>
@endsection
