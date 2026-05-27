@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-bold mb-5">Menu Schedule</h1>

@php $days = [1=>'Monday',2=>'Tuesday',3=>'Wednesday',4=>'Thursday',5=>'Friday',6=>'Saturday',7=>'Sunday']; @endphp

<div class="bg-white rounded-2xl shadow-sm p-6 mb-5">
    <h2 class="text-base font-semibold mb-4 text-gray-700">Add Items to a Day</h2>
    <form method="post" action="{{ route('admin.schedule.store') }}">
        @csrf
        <div class="flex flex-col md:flex-row gap-3">
            <select class="w-full md:w-48 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent"
                    name="day_of_week">
                @foreach($days as $n => $d)
                    <option value="{{ $n }}">{{ $d }}</option>
                @endforeach
            </select>
            <select class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent"
                    name="menu_items[]" multiple size="4">
                @foreach($items as $item)
                    <option value="{{ $item->id }}">{{ $item->category }} — {{ $item->name }}</option>
                @endforeach
            </select>
            <button class="bg-maroon hover:bg-maroon-dark text-white text-sm font-medium px-5 py-2 rounded-lg transition-colors shrink-0 self-start">
                Add
            </button>
        </div>
        <p class="text-xs text-gray-400 mt-2">Hold Ctrl / Cmd to select multiple items.</p>
    </form>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Day</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Item</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Category</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
            @foreach($rows as $row)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium text-gray-700">{{ $days[$row->day_of_week] ?? 'Unknown' }}</td>
                    <td class="px-4 py-3 text-gray-800">{{ $row->name }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $row->category }}</td>
                    <td class="px-4 py-3">
                        <form method="post" action="{{ route('admin.schedule.delete',$row->id) }}">
                            @csrf
                            <button class="border border-red-500 text-red-500 hover:bg-red-500 hover:text-white text-xs px-3 py-1.5 rounded-lg transition-colors">Remove</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
