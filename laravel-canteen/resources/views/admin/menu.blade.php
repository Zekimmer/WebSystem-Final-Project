@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-5">
    <div>
        <h1 class="text-2xl font-bold">Menu Items</h1>
        @if($canteen)
            <p class="text-sm text-gray-400 mt-0.5">Managing: <span class="font-semibold text-maroon">{{ $canteen->name }}</span></p>
        @endif
    </div>
    <a href="{{ route('admin.menu.create') }}"
       class="bg-maroon hover:bg-maroon-dark text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        + Add New Item
    </a>
</div>

{{-- This canteen's current menu --}}
<div class="bg-white rounded-xl shadow-sm overflow-hidden mb-6">
    <div class="px-4 py-3 border-b border-gray-100 bg-gray-50">
        <h2 class="text-sm font-semibold text-gray-700">
            {{ $canteen ? $canteen->name."'s Menu" : 'All Menu Items' }}
        </h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="border-b border-gray-100">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Image</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Name</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Category</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Price</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Stock</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
            @forelse($items as $item)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">
                        @if($item->image_url)
                            <img src="{{ $item->image_url }}" class="w-12 h-10 object-cover rounded-lg" alt="">
                        @else
                            <div class="w-12 h-10 bg-gray-100 rounded-lg"></div>
                        @endif
                    </td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $item->name }}</td>
                    <td class="px-4 py-3 text-gray-500 text-xs">{{ $item->category ?? '—' }}</td>
                    <td class="px-4 py-3 text-right font-semibold text-maroon">₱{{ number_format($item->price, 2) }}</td>
                    <td class="px-4 py-3 text-right">
                        @php $stock = $item->stock ?? 0; @endphp
                        <span class="inline-flex items-center justify-center w-10 h-6 rounded-full text-xs font-bold
                            {{ $stock >= 20 ? 'bg-green-100 text-green-700' : ($stock >= 5 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-600') }}">
                            {{ $stock }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2 justify-end">
                            <a href="{{ route('admin.menu.edit', $item->id) }}"
                               class="border border-maroon text-maroon hover:bg-maroon hover:text-white text-xs px-2.5 py-1.5 rounded-lg transition-colors">
                                Edit
                            </a>
                            <form method="post" action="{{ route('admin.menu.delete', $item->id) }}">
                                @csrf
                                <button class="border border-red-400 text-red-500 hover:bg-red-500 hover:text-white text-xs px-2.5 py-1.5 rounded-lg transition-colors">
                                    {{ $canteen ? 'Remove' : 'Delete' }}
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-gray-400">
                        {{ $canteen ? 'No items in your canteen yet. Add below or create a new one.' : 'No menu items found.' }}
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Global items not yet in this canteen --}}
@if($canteen && $unassigned->isNotEmpty())
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="px-4 py-3 border-b border-gray-100 bg-gray-50">
        <h2 class="text-sm font-semibold text-gray-700">Add Existing Items to Your Canteen</h2>
        <p class="text-xs text-gray-400 mt-0.5">These items are in the system but not offered by your canteen yet.</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="border-b border-gray-100">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Name</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Category</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Price</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide">Set Your Stock</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
            @foreach($unassigned as $item)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $item->name }}</td>
                    <td class="px-4 py-3 text-gray-500 text-xs">{{ $item->category ?? '—' }}</td>
                    <td class="px-4 py-3 text-right font-semibold text-maroon">₱{{ number_format($item->price, 2) }}</td>
                    <td class="px-4 py-3">
                        <form class="flex items-center gap-2 justify-center" method="post" action="{{ route('admin.menu.assign') }}">
                            @csrf
                            <input type="hidden" name="menu_item_id" value="{{ $item->id }}">
                            <input class="w-20 px-2 py-1 border border-gray-300 rounded-lg text-sm text-center focus:outline-none focus:ring-2 focus:ring-maroon"
                                   type="number" name="stock" min="0" value="{{ $item->stock }}" placeholder="Stock">
                            <button class="bg-maroon hover:bg-maroon-dark text-white text-xs font-medium px-3 py-1.5 rounded-lg transition-colors">
                                Add to My Menu
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
