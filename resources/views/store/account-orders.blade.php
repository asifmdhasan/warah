@extends('layouts.store')
@section('title', 'My orders | Warah')
@section('content')
<section class="store-page"><span class="warah-kicker">YOUR ACCOUNT</span><h1>My orders</h1>@if($orders->isEmpty())<div class="catalog-empty">You have not placed an order yet. <a href="{{ route('store.products') }}">Explore the collections</a></div>@else<table class="store-table"><thead><tr><th>ORDER</th><th>DATE</th><th>STATUS</th><th>TOTAL</th></tr></thead><tbody>@foreach($orders as $order)<tr><td>{{ $order->order_number }}</td><td>{{ $order->created_at->format('d M Y') }}</td><td><span class="store-status">{{ $order->status }}</span></td><td>৳{{ number_format($order->total) }}</td></tr>@endforeach</tbody></table>{{ $orders->links() }}@endif<form method="post" action="{{ route('logout') }}" class="mt-4">@csrf<button class="store-btn" type="submit">SIGN OUT</button></form></section>
@endsection
