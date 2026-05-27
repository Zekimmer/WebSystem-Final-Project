@extends('layouts.app')
@section('title','Login — OMNHS Canteen')
@section('content')
<div class="w-full max-w-sm">
    <div class="text-center mb-6">
        <img src="/img/omnhslogo.jpg" class="w-20 h-20 rounded-full object-cover mx-auto border-4 border-white shadow-md" alt="">
        <h1 class="text-2xl font-bold mt-4 text-gray-800">OMNHS Canteen</h1>
        <p class="text-sm text-gray-500 mt-1">Ordering &amp; Management System</p>
    </div>
    <div class="bg-white rounded-2xl shadow-lg p-7">
        <form method="post" action="{{ route('login.store') }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                <input class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent"
                       name="username" value="{{ old('username') }}" required autofocus>
            </div>
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent"
                       type="password" name="password" required>
            </div>
            <button class="w-full bg-maroon hover:bg-maroon-dark text-white font-semibold py-2.5 rounded-lg transition-colors">
                Login
            </button>
        </form>
        <a class="block text-xs text-center mt-4 text-maroon hover:underline" href="{{ route('password.forgot') }}">
            Forgot password?
        </a>
    </div>
</div>
@endsection
