@php
    function badgeClass(string $status): string {
        return match($status) {
            'pending'   => 'bg-yellow-100 text-yellow-800',
            'preparing' => 'bg-blue-100 text-blue-800',
            'ready'     => 'bg-green-100 text-green-800',
            'completed' => 'bg-gray-100 text-gray-600',
            'cancelled' => 'bg-red-100 text-red-700',
            default     => 'bg-gray-100 text-gray-600',
        };
    }
@endphp
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Order #</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Transaction</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Customer</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Type</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Pickup</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Total</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Created</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Pay Before</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
            @forelse($orders as $order)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-semibold text-maroon">#{{ $order->id }}</td>
                    <td class="px-4 py-3 text-xs">
                        @if($order->transaction_id)
                            <a href="{{ route('employee.receipt',$order->transaction_id) }}"
                               class="text-maroon hover:underline font-medium">{{ $order->transaction_code }}</a>
                        @else
                            <span class="text-gray-400">—</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-gray-800">{{ $order->customer_name }}</td>
                    <td class="px-4 py-3 text-gray-500 text-xs">{{ $order->customer_type }}</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ badgeClass($order->status) }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-xs text-gray-500">{{ $order->preferred_time ?? '—' }}</td>
                    <td class="px-4 py-3 text-right font-semibold text-gray-800">₱{{ number_format($order->total,2) }}</td>
                    <td class="px-4 py-3 text-xs text-gray-400">{{ $order->created_at }}</td>
                    <td class="px-4 py-3 text-xs {{ $order->expires_at ? 'text-orange-600 font-medium' : 'text-gray-400' }}">
                        {{ $order->expires_at ? $order->expires_at->format('H:i:s') : '—' }}
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-1.5">
                            @if($order->status === 'pending')
                                <form method="post" action="{{ route('employee.paid',$order->id) }}">
                                    @csrf<button class="bg-maroon hover:bg-maroon-dark text-white text-xs px-3 py-1.5 rounded-lg transition-colors font-medium">Paid</button>
                                </form>
                                <form method="post" action="{{ route('employee.cancel',$order->id) }}">
                                    @csrf<button class="border border-red-500 text-red-500 hover:bg-red-500 hover:text-white text-xs px-2.5 py-1.5 rounded-lg transition-colors">Cancel</button>
                                </form>
                            @elseif($order->status === 'preparing')
                                <form method="post" action="{{ route('employee.ready',$order->id) }}">
                                    @csrf<button class="bg-blue-600 hover:bg-blue-700 text-white text-xs px-3 py-1.5 rounded-lg transition-colors font-medium">Mark Ready</button>
                                </form>
                                <form method="post" action="{{ route('employee.cancel',$order->id) }}">
                                    @csrf<button class="border border-red-500 text-red-500 hover:bg-red-500 hover:text-white text-xs px-2.5 py-1.5 rounded-lg transition-colors">Cancel</button>
                                </form>
                            @elseif($order->status === 'ready')
                                <form method="post" action="{{ route('employee.completed',$order->id) }}">
                                    @csrf<button class="bg-green-600 hover:bg-green-700 text-white text-xs px-3 py-1.5 rounded-lg transition-colors font-medium">Complete</button>
                                </form>
                            @elseif($order->transaction_id)
                                <a href="{{ route('employee.receipt',$order->transaction_id) }}"
                                   class="border border-maroon text-maroon hover:bg-maroon hover:text-white text-xs px-3 py-1.5 rounded-lg transition-colors">Print</a>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="px-4 py-8 text-center text-gray-400">No orders found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
