@extends('layouts.app')
@section('content')
<div class="flex items-center gap-3 mb-5">
    <a href="{{ route('superadmin.canteens') }}"
       class="text-gray-400 hover:text-gray-600 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <h1 class="text-2xl font-bold">{{ $canteen ? 'Edit' : 'Create' }} Canteen</h1>
</div>

<div class="bg-white rounded-2xl shadow-sm p-6 max-w-lg">
    <form method="post"
          action="{{ $canteen ? route('superadmin.canteens.update',$canteen->id) : route('superadmin.canteens.store') }}"
          class="space-y-4">
        @csrf

        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Canteen Name</label>
            <input class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent"
                   name="name"
                   placeholder="e.g. Main Canteen, Canteen B"
                   value="{{ old('name', $canteen->name ?? '') }}"
                   required>
        </div>

        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Description <span class="text-gray-300">(optional)</span></label>
            <textarea class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent resize-none"
                      name="description"
                      placeholder="Brief description of this canteen"
                      rows="3">{{ old('description', $canteen->description ?? '') }}</textarea>
        </div>

        @if($canteen)
        <div>
            <label class="flex items-center gap-2 cursor-pointer">
                <input class="w-4 h-4 rounded border-gray-300 text-maroon focus:ring-maroon"
                       type="checkbox" name="is_open" value="1"
                       @checked(old('is_open', $canteen->is_open ?? true))>
                <span class="text-sm text-gray-700">Currently open <span class="text-gray-400">(visible to students and teachers)</span></span>
            </label>
        </div>
        @endif

        <div class="flex gap-3 pt-2">
            <button class="bg-maroon hover:bg-maroon-dark text-white font-semibold px-6 py-2.5 rounded-lg transition-colors">
                Save
            </button>
            <a href="{{ route('superadmin.canteens') }}"
               class="border border-gray-300 text-gray-600 hover:bg-gray-50 font-medium px-6 py-2.5 rounded-lg transition-colors">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
