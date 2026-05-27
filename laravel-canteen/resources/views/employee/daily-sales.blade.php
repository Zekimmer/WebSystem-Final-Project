@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-5 print:hidden">
    <h1 class="text-2xl font-bold">Daily Sales Report</h1>
    <button onclick="window.print()"
            class="bg-maroon hover:bg-maroon-dark text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        Print Report
    </button>
</div>

<form class="flex gap-2 mb-5 print:hidden">
    <input class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent"
           type="date" name="date" value="{{ $date }}">
    <button class="bg-maroon hover:bg-maroon-dark text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">Filter</button>
</form>

{{-- Print header (only shows when printing) --}}
<div class="hidden print:block text-center mb-6">
    <h2 class="text-xl font-bold">OMNHS Canteen</h2>
    <p class="text-gray-500">Daily Sales Report — {{ \Carbon\Carbon::parse($date)->format('F d, Y') }}</p>
</div>

@include('employee.order-table',['status'=>'completed'])

<div class="bg-white rounded-xl shadow-sm p-4 mt-4 flex items-center justify-between">
    <span class="text-sm text-gray-500">
        {{ $orders->count() }} completed order(s) for {{ \Carbon\Carbon::parse($date)->format('F d, Y') }}
    </span>
    <span class="text-xl font-bold text-maroon">Total: ₱{{ number_format($totalSales, 2) }}</span>
</div>

<style>
@media print {
    nav, aside, .print\:hidden, button { display: none !important; }
    body { background: white; }
    main { padding: 0 !important; margin: 0 !important; max-width: 100% !important; }
}
</style>
@endsection
