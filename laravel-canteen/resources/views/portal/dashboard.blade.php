@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-5">
    <h1 class="text-2xl font-bold">{{ now()->format('l') }} Menu</h1>
    <a href="{{ route('portal.my-order') }}"
       class="border border-maroon text-maroon hover:bg-maroon hover:text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        View My Order
    </a>
</div>

{{-- Canteen selector --}}
@if($canteens->isNotEmpty())
<div class="flex flex-wrap gap-2 mb-6">
    @foreach($canteens as $canteen)
        <a href="{{ route('portal.dashboard', ['canteen_id' => $canteen->id]) }}"
           class="px-4 py-2 rounded-lg text-sm font-medium transition-colors border
               {{ $canteen->id == $selectedId
                   ? 'bg-maroon text-white border-maroon'
                   : 'bg-white text-gray-600 border-gray-200 hover:border-maroon hover:text-maroon' }}">
            {{ $canteen->name }}
        </a>
    @endforeach
</div>
@endif

{{-- Selected canteen items --}}
@forelse($items->groupBy(fn($item) => $item->category ?: 'Uncategorized') as $category => $categoryItems)
    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3 mt-5">{{ $category }}</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($categoryItems as $item)
            <div class="bg-white rounded-xl shadow-sm p-4 flex gap-3 hover:shadow-md transition-shadow">
                @if($item->image_url)
                    <img class="menu-img shrink-0" src="{{ $item->image_url }}" alt="">
                @else
                    <div class="menu-img shrink-0 bg-gray-100 flex items-center justify-center text-gray-300 text-xs rounded-lg"></div>
                @endif
                <div class="flex-1 min-w-0">
                    <h4 class="font-semibold text-gray-800 text-sm leading-tight">{{ $item->name }}</h4>
                    <div class="text-xs text-gray-400 mt-0.5">
                        Stock: <span class="{{ $item->stock < 5 ? 'text-red-500 font-medium' : 'text-gray-500' }}">{{ $item->stock }}</span>
                    </div>
                    <div class="font-bold text-maroon mt-1">₱{{ number_format($item->price, 2) }}</div>
                    <form class="flex gap-2 mt-2" method="post" action="{{ route('portal.add') }}">
                        @csrf
                        <input type="hidden" name="item_id" value="{{ $item->id }}">
                        <input type="hidden" name="canteen_id" value="{{ $item->canteen_id }}">
                        <input class="w-16 px-2 py-1 border border-gray-300 rounded-lg text-sm text-center focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent"
                               type="number" min="1" max="{{ $item->stock }}" name="quantity" value="1">
                        <button class="bg-maroon hover:bg-maroon-dark text-white text-xs font-medium px-3 py-1 rounded-lg transition-colors disabled:opacity-40 disabled:cursor-not-allowed"
                                @if($item->stock < 1) disabled @endif>
                            Add
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@empty
    <div class="bg-blue-50 border border-blue-200 text-blue-800 text-sm p-4 rounded-xl">
        No menu is scheduled for today. Please check back later.
    </div>
@endforelse
@endsection
