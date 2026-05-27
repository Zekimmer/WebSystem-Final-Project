@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-5 print:hidden">
    <h1 class="text-2xl font-bold">Transaction Receipt</h1>
    <button onclick="window.print()"
            class="bg-maroon hover:bg-maroon-dark text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        Print Receipt
    </button>
</div>

<div class="bg-white rounded-2xl shadow-sm max-w-2xl mx-auto p-7">
    <div class="text-center border-b border-gray-100 pb-5 mb-5">
        <h2 class="text-xl font-bold text-gray-800">OMNHS Canteen</h2>
        <p class="text-sm text-gray-400 mt-1">Official Order Receipt</p>
    </div>

    <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
        <div>
            <div class="text-xs text-gray-400 uppercase tracking-wide mb-0.5">Transaction ID</div>
            <div class="font-bold text-maroon">{{ $transaction->code }}</div>
        </div>
        <div>
            <div class="text-xs text-gray-400 uppercase tracking-wide mb-0.5">Order ID</div>
            <div class="font-bold">#{{ $order->id }}</div>
        </div>
        <div>
            <div class="text-xs text-gray-400 uppercase tracking-wide mb-0.5">Customer</div>
            <div class="font-semibold">{{ $order->customer_name }}</div>
        </div>
        <div>
            <div class="text-xs text-gray-400 uppercase tracking-wide mb-0.5">Date Paid</div>
            <div class="font-semibold">{{ $transaction->transaction_date }}</div>
        </div>
    </div>

    <table class="w-full text-sm mb-5">
        <thead class="border-b-2 border-gray-200">
            <tr>
                <th class="pb-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Item</th>
                <th class="pb-2 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide">Qty</th>
                <th class="pb-2 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Price</th>
                <th class="pb-2 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Subtotal</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
        @foreach($lines as $line)
            <tr>
                <td class="py-2.5 text-gray-800">{{ $line->name }}</td>
                <td class="py-2.5 text-center text-gray-600">{{ $line->quantity }}</td>
                <td class="py-2.5 text-right text-gray-600">₱{{ number_format($line->price,2) }}</td>
                <td class="py-2.5 text-right font-medium">₱{{ number_format($line->price * $line->quantity,2) }}</td>
            </tr>
        @endforeach
        </tbody>
        <tfoot class="border-t-2 border-gray-200">
            <tr>
                <td colspan="3" class="pt-3 text-right font-bold text-gray-700">Total</td>
                <td class="pt-3 text-right font-bold text-xl text-maroon">₱{{ number_format($transaction->amount,2) }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="text-center text-xs text-gray-400 border-t border-gray-100 pt-4">
        Thank you for your order! — OMNHS Canteen
    </div>
</div>

<style>
@media print {
    nav, .print\:hidden { display: none !important; }
    body { background: white; }
    main { padding: 0 !important; max-width: 100% !important; }
    .rounded-2xl { border-radius: 0; box-shadow: none; }
}
</style>
@endsection
