@extends('layouts.app')
@section('content')
<div class="max-w-lg">
    <h1 class="text-2xl font-bold mb-6">System Settings</h1>

    <div class="bg-white rounded-2xl shadow-sm p-7">
        <form method="post" action="{{ route('superadmin.settings.save') }}">
            @csrf

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Order Payment Expiry</label>
                <p class="text-xs text-gray-400 mb-3">
                    How long a confirmed order stays in <strong>pending</strong> before it is automatically cancelled.
                    Useful for demos — set it short so panelists can see the auto-cancel in action.
                </p>
                <select name="order_expiry_seconds"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon focus:border-transparent">
                    @php
                        $current = (int) ($settings['order_expiry_seconds'] ?? 900);
                        $options = [
                            10  => '10 seconds',
                            30  => '30 seconds',
                            60  => '1 minute',
                            300 => '5 minutes',
                            600 => '10 minutes',
                            900 => '15 minutes (default)',
                        ];
                    @endphp
                    @foreach($options as $seconds => $label)
                        <option value="{{ $seconds }}" @selected($current === $seconds)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <button class="w-full bg-maroon hover:bg-maroon-dark text-white font-semibold py-2.5 rounded-lg transition-colors">
                Save Settings
            </button>
        </form>
    </div>
</div>
@endsection
