@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-bold mb-5">Point of Sale</h1>

<form method="post" action="{{ route('employee.checkout') }}">
    @csrf
    <div class="bg-white rounded-2xl shadow-sm p-5 mb-5">
        <h2 class="text-base font-semibold mb-4 text-gray-700">Customer</h2>
        <div class="flex flex-col sm:flex-row gap-3">
            <select class="w-full sm:w-48 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent"
                    name="customer_type" id="customerType" onchange="toggleCustomerId(this.value)">
                <option value="Walk-in">Walk-in</option>
                <option value="Student">Student</option>
                <option value="Teacher">Teacher</option>
            </select>
            <select class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent hidden"
                    name="customer_id" id="customerSelect">
                <option value="">— Select customer —</option>
                <optgroup label="Students">
                    @foreach($customers['students'] as $s)
                        <option value="{{ $s->id }}">{{ $s->last_name }}, {{ $s->first_name }} ({{ $s->student_id }})</option>
                    @endforeach
                </optgroup>
                <optgroup label="Teachers">
                    @foreach($customers['teachers'] as $t)
                        <option value="{{ $t->id }}">{{ $t->last_name }}, {{ $t->first_name }} ({{ $t->teacher_id }})</option>
                    @endforeach
                </optgroup>
            </select>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden mb-5">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Item</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Stock</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Price</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide w-28">Qty</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                @foreach($items as $item)
                    <tr class="hover:bg-gray-50 {{ $item->stock < 1 ? 'opacity-40' : '' }}">
                        <td class="px-4 py-3 font-medium text-gray-800">{{ $item->name }}
                            @if($item->category)<span class="ml-1 text-xs text-gray-400">{{ $item->category }}</span>@endif
                        </td>
                        <td class="px-4 py-3 text-right text-gray-500">{{ $item->stock }}</td>
                        <td class="px-4 py-3 text-right font-semibold text-maroon">₱{{ number_format($item->price,2) }}</td>
                        <td class="px-4 py-3 text-center">
                            <input class="w-20 px-2 py-1.5 border border-gray-300 rounded-lg text-sm text-center focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent"
                                   type="number" min="0" max="{{ $item->stock }}"
                                   name="items[{{ $item->id }}]" value="0"
                                   @disabled($item->stock < 1)>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <button class="bg-maroon hover:bg-maroon-dark text-white font-semibold px-8 py-3 rounded-xl transition-colors shadow-sm">
        Create Order
    </button>
</form>

<script>
function toggleCustomerId(type) {
    const sel = document.getElementById('customerSelect');
    sel.classList.toggle('hidden', type === 'Walk-in');
}
</script>
@endsection
