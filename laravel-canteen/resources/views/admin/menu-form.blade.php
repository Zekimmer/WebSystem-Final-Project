@extends('layouts.app')
@section('content')
<div class="max-w-lg">
    <div class="flex items-center gap-3 mb-5">
        <a href="{{ route('admin.menu') }}" class="text-gray-400 hover:text-gray-600 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold">{{ $item ? 'Edit' : 'Create' }} Menu Item</h1>
            @if($canteen)
                <p class="text-xs text-gray-400 mt-0.5">Will be added to <span class="font-semibold text-maroon">{{ $canteen->name }}</span></p>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm p-7">
        <form method="post" enctype="multipart/form-data"
              action="{{ $item ? route('admin.menu.update', $item->id) : route('admin.menu.store') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-xs font-medium text-gray-500 mb-1">Name <span class="text-red-500">*</span></label>
                <input class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent"
                       name="name" value="{{ old('name', $item->name ?? '') }}" placeholder="e.g. Adobo, Iced Tea" required>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-medium text-gray-500 mb-1">Category</label>
                <input class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent"
                       name="category" placeholder="e.g. Meal, Snack, Beverage" value="{{ old('category', $item->category ?? '') }}">
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Price <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">₱</span>
                        <input class="w-full pl-7 pr-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent"
                               type="number" step="0.01" min="0" name="price"
                               value="{{ old('price', $item->price ?? '') }}" required>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">
                        {{ $canteen ? 'Your Stock' : 'Stock' }} <span class="text-red-500">*</span>
                    </label>
                    <input class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent"
                           type="number" min="0" name="stock"
                           value="{{ old('stock', $item->stock ?? 100) }}" required>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-xs font-medium text-gray-500 mb-1">Image</label>
                <input class="w-full text-sm text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-medium file:bg-maroon-soft file:text-maroon hover:file:bg-maroon hover:file:text-white file:cursor-pointer file:transition-colors"
                       type="file" name="image" accept="image/*">
                @if($item && $item->image_url)
                    <div class="mt-2 flex items-center gap-3">
                        <img src="{{ $item->image_url }}" class="h-16 rounded-lg object-cover" alt="">
                        <span class="text-xs text-gray-400">Upload a new file to replace the current image.</span>
                    </div>
                @endif
            </div>

            <button class="w-full bg-maroon hover:bg-maroon-dark text-white font-semibold py-2.5 rounded-lg transition-colors">
                Save Item
            </button>
        </form>
    </div>
</div>
@endsection
