@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-bold mb-5">Login Users</h1>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Username</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Role</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Active</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Must Change PW</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
            @foreach($users as $u)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-semibold text-gray-800">{{ $u->Username }}</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium
                            {{ $u->Role === 'SuperAdmin' ? 'bg-maroon-soft text-maroon' : 'bg-gray-100 text-gray-600' }}">
                            {{ $u->Role }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        @if($u->IsActive)
                            <span class="inline-flex items-center gap-1 text-xs font-medium text-green-700">
                                <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Yes
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 text-xs font-medium text-gray-400">
                                <span class="w-1.5 h-1.5 bg-gray-300 rounded-full"></span> No
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-xs {{ $u->MustChangePassword ? 'text-orange-600 font-medium' : 'text-gray-400' }}">
                        {{ $u->MustChangePassword ? 'Yes' : 'No' }}
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <form method="post" action="{{ route('superadmin.users.toggle',$u->Id) }}">
                                @csrf
                                <button class="border border-maroon text-maroon hover:bg-maroon hover:text-white text-xs px-2.5 py-1.5 rounded-lg transition-colors">
                                    {{ $u->IsActive ? 'Deactivate' : 'Activate' }}
                                </button>
                            </form>
                            <form method="post" action="{{ route('superadmin.users.archive',$u->Id) }}">
                                @csrf
                                <button class="border border-red-400 text-red-500 hover:bg-red-500 hover:text-white text-xs px-2.5 py-1.5 rounded-lg transition-colors">
                                    Archive
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
