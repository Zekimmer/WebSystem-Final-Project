@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-5">
    <div>
        <h1 class="text-2xl font-bold">{{ ucfirst($status) }} Orders</h1>
        <p class="text-xs text-gray-400 mt-0.5">Auto-refreshing every 5 seconds</p>
    </div>
    <form class="flex gap-2">
        <input class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent"
               name="order_id" placeholder="Search Order #">
        <button class="border border-maroon text-maroon hover:bg-maroon hover:text-white text-sm px-4 py-2 rounded-lg transition-colors">
            Search
        </button>
    </form>
</div>
@include('employee.order-table')
@endsection
@push('scripts')
<script>
    setInterval(() => {
        const active = document.activeElement;
        if (!active || !['INPUT','SELECT','TEXTAREA'].includes(active.tagName)) {
            window.location.reload();
        }
    }, 5000);
</script>
@endpush
