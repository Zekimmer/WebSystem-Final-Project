@extends('layouts.app')
@section('content')
<div class="flex items-center gap-3 mb-5">
    <a href="{{ route('superadmin.people',[$type]) }}"
       class="text-gray-400 hover:text-gray-600 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <h1 class="text-2xl font-bold">{{ $person ? 'Edit' : 'Create' }} {{ ucfirst(rtrim($type,'s')) }}</h1>
</div>

<div class="bg-white rounded-2xl shadow-sm p-6 max-w-lg">
    <form method="post" action="{{ $person ? route('superadmin.people.update',[$type,$person->id]) : route('superadmin.people.store',$type) }}"
          class="space-y-4">
        @csrf

        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">{{ strtoupper(str_replace('_',' ',$cfg['id'])) }}</label>
            <input class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent"
                   name="{{ $cfg['id'] }}"
                   placeholder="{{ ucwords(str_replace('_',' ',$cfg['id'])) }}"
                   value="{{ old($cfg['id'], $person->{$cfg['id']} ?? '') }}"
                   required>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">First Name</label>
                <input class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent"
                       name="first_name"
                       placeholder="First name"
                       value="{{ old('first_name', $person->first_name ?? '') }}"
                       required>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Last Name</label>
                <input class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent"
                       name="last_name"
                       placeholder="Last name"
                       value="{{ old('last_name', $person->last_name ?? '') }}"
                       required>
            </div>
        </div>

        @foreach($cfg['extra'] as $field)
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">{{ ucwords(str_replace('_',' ',$field)) }}</label>
            <input class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent"
                   name="{{ $field }}"
                   placeholder="{{ ucwords(str_replace('_',' ',$field)) }}"
                   value="{{ old($field, $person->{$field} ?? '') }}">
        </div>
        @endforeach

        @if($type === 'employees')
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Assigned Canteen</label>
            <select class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent"
                    name="canteen_id">
                <option value="">— No canteen assigned —</option>
                @foreach($canteens as $canteen)
                    <option value="{{ $canteen->id }}"
                        @selected(old('canteen_id', $person->canteen_id ?? '') == $canteen->id)>
                        {{ $canteen->name }}
                    </option>
                @endforeach
            </select>
        </div>
        @endif

        @if($person)
        <div>
            <label class="flex items-center gap-2 cursor-pointer">
                <input class="w-4 h-4 rounded border-gray-300 text-maroon focus:ring-maroon"
                       type="checkbox" name="is_active" value="1"
                       @checked($person->is_active)>
                <span class="text-sm text-gray-700">Active</span>
            </label>
        </div>
        @endif

        <div class="flex gap-3 pt-2">
            <button class="bg-maroon hover:bg-maroon-dark text-white font-semibold px-6 py-2.5 rounded-lg transition-colors">
                Save
            </button>
            <a href="{{ route('superadmin.people',[$type]) }}"
               class="border border-gray-300 text-gray-600 hover:bg-gray-50 font-medium px-6 py-2.5 rounded-lg transition-colors">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
