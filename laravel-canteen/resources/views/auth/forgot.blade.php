@extends('layouts.app')
@section('title','Reset Password — OMNHS Canteen')
@section('content')
<div class="w-full max-w-sm">
    <h1 class="text-2xl font-bold mb-5 text-gray-800">Reset Password</h1>
    <div class="bg-white rounded-2xl shadow-lg p-7">
        <form method="post" action="{{ route('password.reset') }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent" name="role">
                    <option>Student</option>
                    <option>Teacher</option>
                    <option>Employee</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">User ID</label>
                <input class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent"
                       name="user_id" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                <input class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent"
                       type="password" name="new_password" required>
            </div>
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                <input class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent"
                       type="password" name="new_password_confirmation" required>
            </div>
            <button class="w-full bg-maroon hover:bg-maroon-dark text-white font-semibold py-2.5 rounded-lg transition-colors">
                Reset Password
            </button>
        </form>
        <a class="block text-xs text-center mt-4 text-maroon hover:underline" href="{{ route('login') }}">Back to Login</a>
    </div>
</div>
@endsection
