@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-bold mb-5">Super Admin Dashboard</h1>

<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
    @foreach($stats as $label => $value)
    <div class="bg-white rounded-xl shadow-sm p-4">
        <div class="text-xs text-gray-400 uppercase tracking-wide mb-1">{{ ucfirst($label) }}</div>
        <div class="text-2xl font-bold text-maroon">{{ $value }}</div>
    </div>
    @endforeach
</div>

<h2 class="text-base font-semibold text-gray-700 mb-3">Recent Activity</h2>
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">When</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Actor</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Action</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Entity</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Details</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
            @forelse($logs as $log)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-xs text-gray-400 whitespace-nowrap">{{ $log->OccurredAt }}</td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $log->ActorUsername }}</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-maroon-soft text-maroon">
                            {{ $log->Action }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-gray-600 text-xs">{{ $log->EntityType }} {{ $log->EntityKey }}</td>
                    <td class="px-4 py-3 text-gray-500 text-xs max-w-xs truncate">{{ $log->Details }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">No activity logs yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
