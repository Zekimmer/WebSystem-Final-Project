@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-5">
    <h1 class="text-2xl font-bold">Cashier Dashboard</h1>
    @if($canteen)
        <span class="inline-flex items-center gap-2 text-sm font-medium px-4 py-1.5 rounded-full
                     {{ $canteen->is_open ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
            <span class="w-2 h-2 rounded-full {{ $canteen->is_open ? 'bg-green-500' : 'bg-gray-400' }}"></span>
            {{ $canteen->name }} — {{ $canteen->is_open ? 'Open' : 'Closed' }}
        </span>
    @endif
</div>

<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
    @foreach($stats as $label => $value)
    <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-maroon">
        <div class="text-xs text-gray-500 uppercase tracking-wide mb-1">{{ ucwords(str_replace('_',' ',$label)) }}</div>
        <div class="text-xl font-bold text-gray-800">
            {{ str_contains($label,'sales') ? '₱'.number_format($value,2) : $value }}
        </div>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <h2 class="text-base font-semibold mb-3">Recent Orders</h2>
        @include('employee.order-table',['orders'=>$recent,'status'=>'all'])
    </div>
    <div>
        <h2 class="text-base font-semibold mb-3">Top Items Today</h2>
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Item</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Sold</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                @forelse($topItems as $item)
                    <tr><td class="px-4 py-3 text-gray-800">{{ $item->name }}</td><td class="px-4 py-3 text-right font-bold text-maroon">{{ $item->total_qty }}</td></tr>
                @empty
                    <tr><td colspan="2" class="px-4 py-6 text-center text-gray-400 text-sm">No sales yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>setInterval(() => window.location.reload(), 10000);</script>
@endpush
