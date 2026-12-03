@extends('layouts.store')
@section('title', 'Sign in | Warah')
@section('content')
<section class="store-auth"><span class="warah-kicker">WELCOME BACK</span><h1>Sign in</h1><p>Access your Warah account and orders.</p><form method="post" action="{{ route('login.store') }}">@csrf<label>Email address</label><input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required><label>Password</label><input type="password" name="password" autocomplete="current-password" required><label class="d-flex align-items-center gap-2"><input type="checkbox" name="remember" value="1" style="width:auto"> Remember me</label>@error('email')<small class="text-danger">{{ $message }}</small>@enderror<button class="store-btn" type="submit">SIGN IN</button></form><p class="mt-3">New to Warah? <a href="{{ route('register') }}">Create an account</a></p></section>
@endsection
