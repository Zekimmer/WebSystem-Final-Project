@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-bold mb-5">Menu Admin Dashboard</h1>

<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
    @foreach($stats as $label => $value)
    <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-maroon">
        <div class="text-xs text-gray-500 uppercase tracking-wide mb-1">{{ ucwords(str_replace('_',' ',$label)) }}</div>
        <div class="text-2xl font-bold text-gray-800">{{ $value }}</div>
    </div>
    @endforeach
</div>

<h2 class="text-lg font-semibold mb-3">Top Items Today</h2>
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Item</th>
                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Qty Sold</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
        @forelse($topItems as $item)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 text-gray-800">{{ $item->name }}</td>
                <td class="px-4 py-3 text-right font-semibold text-maroon">{{ $item->total_qty }}</td>
            </tr>
        @empty
            <tr><td colspan="2" class="px-4 py-6 text-center text-gray-400 text-sm">No sales yet today.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
