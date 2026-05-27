@extends('layouts.app')
@section('title','Change Password — OMNHS Canteen')
@section('content')
<div class="max-w-md">
    <h1 class="text-2xl font-bold mb-5">Change Password</h1>
    <div class="bg-white rounded-2xl shadow-sm p-7">
        <form method="post" action="{{ route('password.update') }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Current Password</label>
                <input class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent"
                       type="password" name="current_password" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                <input class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent"
                       type="password" name="new_password" required>
            </div>
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
                <input class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent"
                       type="password" name="new_password_confirmation" required>
            </div>
            <button class="w-full bg-maroon hover:bg-maroon-dark text-white font-semibold py-2.5 rounded-lg transition-colors">
                Update Password
            </button>
        </form>
    </div>
</div>
@endsection
