@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-bold mb-1">{{ ucfirst($status) }} Orders</h1>
<p class="text-xs text-gray-400 mb-4">Auto-refreshing every 5 seconds.</p>

@if($status === 'pending')
    <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 text-sm p-4 rounded-xl mb-4">
        Please pay at the cashier within <strong>{{ $expiryLabel }}</strong>. Unpaid orders are automatically cancelled.
    </div>
@elseif($status === 'preparing')
    <div class="bg-blue-50 border border-blue-200 text-blue-800 text-sm p-4 rounded-xl mb-4">
        Your order is being prepared. We'll update the status when it's ready for pickup.
    </div>
@elseif($status === 'ready')
    <div class="bg-green-50 border border-green-200 text-green-800 text-sm p-4 rounded-xl mb-4">
        Your order is <strong>ready!</strong> Please pick it up at the canteen.
    </div>
@endif

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Order #</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Pickup Time</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Created</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Pay Before</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
            @forelse($orders as $order)
                @php
                    $badge = match($order->status) {
                        'pending'   => 'bg-yellow-100 text-yellow-800',
                        'preparing' => 'bg-blue-100 text-blue-800',
                        'ready'     => 'bg-green-100 text-green-800',
                        'completed' => 'bg-gray-100 text-gray-600',
                        'cancelled' => 'bg-red-100 text-red-700',
                        default     => 'bg-gray-100 text-gray-600',
                    };
                @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-semibold text-maroon">#{{ $order->id }}</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $badge }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-gray-500 text-xs">{{ $order->preferred_time ?? '—' }}</td>
                    <td class="px-4 py-3 text-gray-400 text-xs">{{ $order->created_at }}</td>
                    <td class="px-4 py-3 text-xs {{ $order->expires_at ? 'text-orange-600 font-medium' : 'text-gray-400' }}">
                        {{ $order->expires_at ? $order->expires_at->format('Y-m-d H:i:s') : '—' }}
                    </td>
                    <td class="px-4 py-3 text-right font-semibold text-gray-800">₱{{ number_format($order->total,2) }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">No {{ $status }} orders found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($status === 'pending' && session('show_payment_warning'))
<div x-data="{ open: true }" x-show="open" x-cloak
     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-7" @click.stop>
        <h2 class="text-lg font-bold mb-3">Payment Required</h2>
        <p class="text-sm text-gray-600 mb-5">
            Your Order <strong>#{{ session('show_payment_warning') }}</strong> has been submitted.
            Please pay at the cashier within <strong>{{ $expiryLabel }}</strong> or it will be automatically cancelled.
        </p>
        <button @click="open=false"
                class="w-full bg-maroon hover:bg-maroon-dark text-white font-semibold py-2.5 rounded-lg transition-colors">
            I understand
        </button>
    </div>
</div>
@endif
@endsection
@push('scripts')
<script>setInterval(() => window.location.reload(), 5000);</script>
@endpush
