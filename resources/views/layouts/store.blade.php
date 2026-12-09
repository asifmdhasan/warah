<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="description" content="Warah by Rumana Chowdhury — contemporary Bangladeshi craft, thoughtfully made.">
  <title>@yield('title', 'Warah — Contemporary Craft')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@300;400;500&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet"><link href="{{ asset('assets/css/warah-home.css') }}" rel="stylesheet"><link href="{{ asset('assets/css/storefront.css') }}" rel="stylesheet">
  @stack('styles')
</head>
<body class="warah-home">
  <div class="warah-announcement">HANDCRAFTED IN BANGLADESH <span>·</span> MADE TO BE KEPT</div>
  <header class="warah-header">
    <div class="warah-shipping">SHIP TO: <strong>BANGLADESH (BDT ৳)</strong></div>
    <a class="warah-wordmark" href="{{ route('store.homepage') }}">WARAH</a>
    <div class="warah-header-tools"><a href="{{ route('store.products') }}" aria-label="Search"><i class="bi bi-search"></i></a><a href="{{ auth()->check() ? route('account.orders') : route('login') }}" aria-label="Account"><i class="bi bi-person"></i></a><a href="{{ route('cart.index') }}" aria-label="Shopping bag"><i class="bi bi-bag"></i><span>{{ collect(session('cart', []))->sum() }}</span></a></div>
    <button class="warah-menu-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#warahNav" aria-label="Open menu"><i class="bi bi-list"></i></button>
    <nav class="warah-nav collapse" id="warahNav"><a href="{{ route('store.products') }}">COLLECTIONS</a><a href="{{ route('store.products', ['category' => 'aanya']) }}">WOMEN</a><a href="{{ route('store.products') }}">WEDDING</a><a href="{{ route('store.homepage') }}#story">OUR CRAFT</a><a href="{{ route('account.orders') }}">MY ORDERS</a></nav>
  </header>
  @if(session('success'))<div class="container pt-3"><div class="alert alert-success">{{ session('success') }}</div></div>@endif
  @if(session('error'))<div class="container pt-3"><div class="alert alert-danger">{{ session('error') }}</div></div>@endif
  <main>@yield('content')</main>
  <footer class="warah-footer"><div class="warah-footer-main">
    <div class="warah-footer-column"><h3>THE HOUSE OF WARAH</h3><a href="{{ route('store.homepage') }}#story">Craft, community and contemporary design from Bangladesh.</a><a href="{{ route('store.homepage') }}#story">Discover the house</a></div>
    <div class="warah-footer-column"><h3>CLIENT CARE</h3><a href="{{ route('account.orders') }}">Orders &amp; delivery</a><a href="{{ route('store.homepage') }}#appointment">Appointments</a><a href="{{ route('store.homepage') }}#appointment">Contact the studio</a><a href="{{ route('store.homepage') }}#appointment">FAQs</a></div>
    <div class="warah-footer-column"><h3>ABOUT WARAH</h3><a href="{{ route('store.homepage') }}#story">Rumana Chowdhury</a><a href="{{ route('store.homepage') }}#journal">Editorials</a><a href="{{ route('store.homepage') }}#journal">Films &amp; stories</a></div>
    <div class="warah-footer-column"><h3>COLLECTIONS</h3><a href="{{ route('store.products') }}">Women</a><a href="{{ route('store.products') }}">Men</a><a href="{{ route('store.products') }}">Wedding</a><a href="{{ route('store.products') }}">All creations</a></div>
    <div class="warah-footer-column"><h3>NEED HELP?</h3><a href="{{ route('store.homepage') }}#appointment">Studio contact</a><a href="https://www.instagram.com/" target="_blank" rel="noopener">Instagram</a><a href="{{ route('login') }}">My account</a><a href="{{ route('cart.index') }}">Shopping bag</a></div>
  </div><div class="warah-footer-bottom"><span>© {{ date('Y') }} WARAH · RUMANA CHOWDHURY</span><span>MADE WITH CARE IN BANGLADESH</span><div><a href="https://www.instagram.com/" target="_blank" rel="noopener">INSTAGRAM</a><a href="{{ route('store.homepage') }}">PRIVACY</a><a href="{{ route('store.homepage') }}">TERMS</a></div></div></footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body></html>
