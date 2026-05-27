@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-bold mb-5">My Order</h1>

@if(!$order || $lines->isEmpty())
    <div class="bg-blue-50 border border-blue-200 text-blue-800 text-sm p-4 rounded-xl">
        Your current order is empty. Browse the <a href="{{ route('portal.dashboard') }}" class="font-semibold underline">menu</a> to add items.
    </div>
@else
    <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 text-sm p-4 rounded-xl mb-5">
        <strong>Order #{{ $order->id }}</strong> is in your cart. Stock is reserved after payment at the cashier.
    </div>

    <div class="bg-white rounded-2xl shadow-sm overflow-hidden mb-5">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Item</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Price</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide">Qty</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Subtotal</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                @foreach($lines as $line)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium text-gray-800">{{ $line->name }}</td>
                        <td class="px-4 py-3 text-right text-gray-600">₱{{ number_format($line->price,2) }}</td>
                        <td class="px-4 py-3">
                            <form class="flex items-center gap-2 justify-center" method="post"
                                  action="{{ route('portal.item.update',$line->id) }}">
                                @csrf
                                <input class="w-16 px-2 py-1 border border-gray-300 rounded-lg text-sm text-center focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent"
                                       type="number" min="0" max="{{ $line->stock }}" name="quantity" value="{{ $line->quantity }}">
                                <button class="border border-maroon text-maroon hover:bg-maroon hover:text-white text-xs px-2.5 py-1.5 rounded-lg transition-colors">Save</button>
                            </form>
                        </td>
                        <td class="px-4 py-3 text-right font-semibold text-gray-800">₱{{ number_format($line->price * $line->quantity,2) }}</td>
                        <td class="px-4 py-3">
                            <form method="post" action="{{ route('portal.item.remove',$line->id) }}">
                                @csrf
                                <button class="border border-red-400 text-red-500 hover:bg-red-500 hover:text-white text-xs px-2.5 py-1.5 rounded-lg transition-colors">Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm p-5">
        <div class="flex items-center justify-between mb-5">
            <span class="text-lg font-bold text-gray-800">
                Total: <span class="text-maroon">₱{{ number_format($lines->sum(fn($l) => $l->price * $l->quantity),2) }}</span>
            </span>
        </div>
        <form method="post" action="{{ route('portal.confirm',$order->id) }}" class="flex flex-col sm:flex-row gap-4 items-end">
            @csrf
            <div class="w-full sm:w-auto">
                <label class="block text-xs font-medium text-gray-500 mb-1">Preferred Pickup Time</label>
                <select class="w-full sm:w-56 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent"
                        name="preferred_time">
                    <option value="">— Select a time —</option>
                    <option value="10:00 AM">10:00 AM (Morning Break)</option>
                    <option value="12:00 PM">12:00 PM (Lunch Break)</option>
                    <option value="2:00 PM">2:00 PM (Afternoon Break)</option>
                    <option value="ASAP">ASAP</option>
                </select>
            </div>
            <button class="bg-maroon hover:bg-maroon-dark text-white font-semibold px-6 py-2.5 rounded-lg transition-colors shrink-0">
                Confirm Order
            </button>
        </form>
    </div>
@endif
@endsection
