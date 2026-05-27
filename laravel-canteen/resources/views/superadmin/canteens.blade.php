@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-5">
    <h1 class="text-2xl font-bold">Canteen Management</h1>
    <a href="{{ route('superadmin.canteens.create') }}"
       class="bg-maroon hover:bg-maroon-dark text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        Add Canteen
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Name</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Description</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Open</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
            @forelse($canteens as $canteen)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-semibold text-gray-800">{{ $canteen->name }}</td>
                    <td class="px-4 py-3 text-gray-500 text-xs max-w-xs">{{ $canteen->description ?? '—' }}</td>
                    <td class="px-4 py-3">
                        @if($canteen->is_active)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Active
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-500">
                                <span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span> Inactive
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        @if($canteen->is_open)
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700">Open</span>
                        @else
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">Closed</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('superadmin.canteens.edit',$canteen->id) }}"
                               class="border border-maroon text-maroon hover:bg-maroon hover:text-white text-xs px-2.5 py-1.5 rounded-lg transition-colors">
                                Edit
                            </a>
                            <form method="post" action="{{ route('superadmin.canteens.toggle',$canteen->id) }}">
                                @csrf
                                <button class="border border-gray-400 text-gray-500 hover:bg-gray-500 hover:text-white text-xs px-2.5 py-1.5 rounded-lg transition-colors">
                                    {{ $canteen->is_active ? 'Deactivate' : 'Activate' }}
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-4 py-8 text-center text-gray-400">
                        No canteens yet. Add one to get started.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
