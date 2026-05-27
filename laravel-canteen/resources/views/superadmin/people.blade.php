@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-5">
    <h1 class="text-2xl font-bold">{{ ucfirst($type) }}</h1>
    <a href="{{ route('superadmin.people.create',$type) }}"
       class="bg-maroon hover:bg-maroon-dark text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        Add {{ ucfirst(rtrim($type,'s')) }}
    </a>
</div>

@if($type === 'students')
<div class="bg-white rounded-2xl shadow-sm p-5 mb-5">
    <div class="flex flex-col lg:flex-row gap-5 justify-between">
        <div>
            <h2 class="text-base font-semibold mb-1">Batch Create Student Logins</h2>
            <p class="text-sm text-gray-500 mb-1">Import a CSV file to create or update student records and automatically create login accounts.</p>
            <p class="text-xs text-gray-400">CSV headers: <code class="bg-gray-100 px-1 py-0.5 rounded text-xs">student_id, first_name, last_name, grade_level, section</code></p>
        </div>
        <form class="flex gap-2 items-start shrink-0" method="post" action="{{ route('superadmin.students.import') }}" enctype="multipart/form-data">
            @csrf
            <input class="block text-sm text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-maroon-soft file:text-maroon hover:file:bg-maroon hover:file:text-white file:cursor-pointer file:transition-colors"
                   type="file" name="csv_file" accept=".csv,text/csv" required>
            <button class="bg-maroon hover:bg-maroon-dark text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors whitespace-nowrap">
                Import CSV
            </button>
        </form>
    </div>
</div>
@endif

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">ID</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Name</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Extra</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
            @foreach($people as $p)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-xs font-mono text-gray-500">{{ $p->{$cfg['id']} }}</td>
                    <td class="px-4 py-3 font-semibold text-gray-800">{{ $p->first_name }} {{ $p->last_name }}</td>
                    <td class="px-4 py-3 text-xs text-gray-500">
                        {{ $p->grade_level ?? $p->department ?? $p->position ?? '' }}
                        {{ $p->section ?? '' }}
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('superadmin.people.edit',[$type,$p->id]) }}"
                               class="border border-maroon text-maroon hover:bg-maroon hover:text-white text-xs px-2.5 py-1.5 rounded-lg transition-colors">
                                Edit
                            </a>
                            <form method="post" action="{{ route('superadmin.people.login',[$type,$p->id]) }}">
                                @csrf
                                <button class="border border-blue-400 text-blue-500 hover:bg-blue-500 hover:text-white text-xs px-2.5 py-1.5 rounded-lg transition-colors">
                                    Create Login
                                </button>
                            </form>
                            <form method="post" action="{{ route('superadmin.people.reset',[$type,$p->id]) }}">
                                @csrf
                                <button class="border border-gray-400 text-gray-500 hover:bg-gray-500 hover:text-white text-xs px-2.5 py-1.5 rounded-lg transition-colors">
                                    Reset PW
                                </button>
                            </form>
                            <form method="post" action="{{ route('superadmin.people.archive',[$type,$p->id]) }}">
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

<div class="mt-4">{{ $people->links() }}</div>
@endsection
