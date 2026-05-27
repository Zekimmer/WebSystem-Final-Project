<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'OMNHS Canteen')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        maroon: { DEFAULT: '#7a1118', dark: '#520a0f', soft: '#f8ecee' },
                        gold: '#f3c552',
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    <style>
        .menu-img { width:72px; height:56px; object-fit:cover; border-radius:6px; background:#e9ecef; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen text-gray-800">

@php $user = session('user'); @endphp

@php
    $flashPartial = function(string $type): string {
        return match($type) {
            'success' => 'bg-maroon-soft border-maroon/20 text-maroon-dark',
            'error'   => 'bg-red-50 border-red-200 text-red-800',
            default   => 'bg-blue-50 border-blue-200 text-blue-800',
        };
    };
@endphp

@if($user && in_array($user['role'], ['Student', 'Teacher'], true))
{{-- ─── Customer Portal: Fixed Sidebar ─── --}}
<div class="flex min-h-screen" x-data="{ sidebarOpen: false }">

    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen=false"
         class="fixed inset-0 bg-black/40 z-20 md:hidden"></div>

    <aside class="fixed inset-y-0 left-0 w-64 z-30 flex flex-col shadow-xl
                  bg-gradient-to-b from-maroon-dark to-maroon text-white p-5
                  transition-transform duration-200 md:translate-x-0"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'">

        <div class="flex items-center gap-3 pb-5 mb-5 border-b border-white/20">
            <img class="w-11 h-11 rounded-full object-cover border-2 border-white/60 bg-white flex-shrink-0"
                 src="/img/omnhslogo.jpg" alt="">
            <div>
                <div class="font-bold text-sm leading-tight">OMNHS Canteen</div>
                <div class="text-white/65 text-xs">{{ $user['role'] }} Portal</div>
            </div>
        </div>

        <nav class="flex flex-col gap-1 flex-1 overflow-y-auto">
            @php
                $sideLinks = [
                    'Menu'      => route('portal.dashboard'),
                    'My Order'  => route('portal.my-order'),
                    'Pending'   => route('portal.orders','pending'),
                    'Preparing' => route('portal.orders','preparing'),
                    'Ready'     => route('portal.orders','ready'),
                    'Completed' => route('portal.orders','completed'),
                    'Cancelled' => route('portal.orders','cancelled'),
                ];
            @endphp
            @foreach($sideLinks as $label => $href)
                @php $active = request()->fullUrlIs($href); @endphp
                <a href="{{ $href }}"
                   class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm transition-all {{ $active ? 'bg-white/20 text-white font-semibold shadow-inner' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <span class="w-1.5 h-1.5 rounded-full flex-shrink-0 {{ $active ? 'bg-gold' : 'bg-white/30' }}"></span>
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <div class="border-t border-white/20 pt-4 mt-4 shrink-0">
            <div class="text-white/80 text-sm mb-3">
                <span class="font-semibold">{{ $user['full_name'] }}</span>
                <span class="block text-white/55 text-xs">{{ $user['role'] }}</span>
            </div>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button class="w-full border border-white/40 hover:bg-white/10 text-white/90 text-sm px-3 py-2 rounded-lg transition">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 md:ml-64 min-w-0 p-5 md:p-7">
        <button @click="sidebarOpen=!sidebarOpen"
                class="md:hidden mb-4 inline-flex items-center gap-2 bg-maroon text-white text-sm px-3 py-2 rounded-lg">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            Menu
        </button>
        @foreach(['success','error','info'] as $flashType)
            @if(session($flashType))
                <div class="mb-4 p-4 rounded-lg border text-sm {{ $flashPartial($flashType) }}">{{ session($flashType) }}</div>
            @endif
        @endforeach
        @if($errors->any())
            <div class="mb-4 p-4 rounded-lg border bg-red-50 border-red-200 text-red-800 text-sm">{{ $errors->first() }}</div>
        @endif
        @yield('content')
    </main>
</div>

@elseif($user && $user['role'] === 'Staff')
{{-- ─── Canteen Staff: Fixed Sidebar ─── --}}
<div class="flex min-h-screen" x-data="{ sidebarOpen: false }">

    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen=false"
         class="fixed inset-0 bg-black/40 z-20 md:hidden"></div>

    <aside class="fixed inset-y-0 left-0 w-64 z-30 flex flex-col shadow-xl
                  bg-gradient-to-b from-maroon-dark to-maroon text-white p-5
                  transition-transform duration-200 md:translate-x-0"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'">

        <div class="flex items-center gap-3 pb-5 mb-5 border-b border-white/20">
            <img class="w-11 h-11 rounded-full object-cover border-2 border-white/60 bg-white flex-shrink-0"
                 src="/img/omnhslogo.jpg" alt="">
            <div>
                <div class="font-bold text-sm leading-tight">OMNHS Canteen</div>
                <div class="text-white/65 text-xs">Staff Panel</div>
            </div>
        </div>

        <nav class="flex flex-col gap-1 flex-1 overflow-y-auto">
            @php
                $staffLinks = [
                    ['label' => 'Dashboard',   'href' => route('employee.dashboard'),          'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                    ['label' => 'POS',         'href' => route('employee.pos'),                'icon' => 'M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z'],
                    ['label' => 'Pending',     'href' => route('employee.orders','pending'),   'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['label' => 'Preparing',   'href' => route('employee.orders','preparing'), 'icon' => 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10'],
                    ['label' => 'Ready',       'href' => route('employee.orders','ready'),     'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['label' => 'Cancelled',   'href' => route('employee.orders','cancelled'), 'icon' => 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['label' => 'Daily Sales', 'href' => route('employee.sales'),              'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                    ['label' => 'Menu',        'href' => route('admin.menu'),                  'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                    ['label' => 'Schedule',    'href' => route('admin.schedule'),              'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                ];
            @endphp
            @foreach($staffLinks as $link)
                @php $active = request()->url() === $link['href']; @endphp
                <a href="{{ $link['href'] }}"
                   class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm transition-all {{ $active ? 'bg-white/20 text-white font-semibold shadow-inner' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0 {{ $active ? 'opacity-100' : 'opacity-60' }}"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $link['icon'] }}"/>
                    </svg>
                    {{ $link['label'] }}
                    @if($link['label'] === 'Pending')
                        @php $pendingCount = \Illuminate\Support\Facades\DB::table('orders')->where('status','pending')->count(); @endphp
                        @if($pendingCount > 0)
                            <span class="ml-auto bg-gold text-maroon-dark text-xs font-bold px-1.5 py-0.5 rounded-full leading-none">{{ $pendingCount }}</span>
                        @endif
                    @endif
                </a>
            @endforeach
        </nav>

        <div class="border-t border-white/20 pt-4 mt-4 shrink-0">
            <div class="text-white/80 text-sm mb-3">
                <span class="font-semibold">{{ $user['full_name'] }}</span>
                <span class="block text-white/55 text-xs">Canteen Staff</span>
            </div>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button class="w-full border border-white/40 hover:bg-white/10 text-white/90 text-sm px-3 py-2 rounded-lg transition">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 md:ml-64 min-w-0 p-5 md:p-7">
        <button @click="sidebarOpen=!sidebarOpen"
                class="md:hidden mb-4 inline-flex items-center gap-2 bg-maroon text-white text-sm px-3 py-2 rounded-lg">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            Menu
        </button>
        @foreach(['success','error','info'] as $flashType)
            @if(session($flashType))
                <div class="mb-4 p-4 rounded-lg border text-sm {{ $flashPartial($flashType) }}">{{ session($flashType) }}</div>
            @endif
        @endforeach
        @if($errors->any())
            <div class="mb-4 p-4 rounded-lg border bg-red-50 border-red-200 text-red-800 text-sm">{{ $errors->first() }}</div>
        @endif
        @yield('content')
    </main>
</div>

@elseif($user)
{{-- ─── SuperAdmin: Top Navbar ─── --}}
<div x-data="{ navOpen: false }">
    <nav class="bg-maroon-dark text-white shadow-md sticky top-0 z-30">
        <div class="px-4">
            <div class="flex items-center justify-between h-14">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="font-bold text-base tracking-wide shrink-0">OMNHS Canteen</span>
                    <div class="hidden lg:flex items-center gap-0.5 overflow-x-auto">
                        <a href="{{ route('superadmin.dashboard') }}"     class="whitespace-nowrap px-3 py-2 rounded text-sm text-white/80 hover:bg-white/10 hover:text-white transition">Dashboard</a>
                        <a href="{{ route('superadmin.canteens') }}"      class="whitespace-nowrap px-3 py-2 rounded text-sm text-white/80 hover:bg-white/10 hover:text-white transition">Canteens</a>
                        <a href="{{ route('superadmin.users') }}"         class="whitespace-nowrap px-3 py-2 rounded text-sm text-white/80 hover:bg-white/10 hover:text-white transition">Users</a>
                        <a href="{{ route('superadmin.people','students') }}"  class="whitespace-nowrap px-3 py-2 rounded text-sm text-white/80 hover:bg-white/10 hover:text-white transition">Students</a>
                        <a href="{{ route('superadmin.people','teachers') }}"  class="whitespace-nowrap px-3 py-2 rounded text-sm text-white/80 hover:bg-white/10 hover:text-white transition">Teachers</a>
                        <a href="{{ route('superadmin.people','employees') }}" class="whitespace-nowrap px-3 py-2 rounded text-sm text-white/80 hover:bg-white/10 hover:text-white transition">Employees</a>
                        <a href="{{ route('superadmin.settings') }}"          class="whitespace-nowrap px-3 py-2 rounded text-sm text-white/80 hover:bg-white/10 hover:text-white transition">Settings</a>
                    </div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <span class="hidden lg:block text-white/65 text-sm">{{ $user['full_name'] }}</span>
                    <form method="post" action="{{ route('logout') }}" class="hidden lg:block">
                        @csrf
                        <button class="border border-white/40 hover:bg-white/10 text-sm px-3 py-1.5 rounded-lg transition">Logout</button>
                    </form>
                    <button @click="navOpen=!navOpen" class="lg:hidden p-2 rounded hover:bg-white/10">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                </div>
            </div>
            <div x-show="navOpen" x-cloak class="lg:hidden border-t border-white/20 py-2">
                <a href="{{ route('superadmin.dashboard') }}"      class="block px-3 py-2 text-sm text-white/80 hover:bg-white/10 rounded">Dashboard</a>
                <a href="{{ route('superadmin.canteens') }}"       class="block px-3 py-2 text-sm text-white/80 hover:bg-white/10 rounded">Canteens</a>
                <a href="{{ route('superadmin.users') }}"          class="block px-3 py-2 text-sm text-white/80 hover:bg-white/10 rounded">Users</a>
                <a href="{{ route('superadmin.people','students') }}"  class="block px-3 py-2 text-sm text-white/80 hover:bg-white/10 rounded">Students</a>
                <a href="{{ route('superadmin.people','teachers') }}"  class="block px-3 py-2 text-sm text-white/80 hover:bg-white/10 rounded">Teachers</a>
                <a href="{{ route('superadmin.people','employees') }}" class="block px-3 py-2 text-sm text-white/80 hover:bg-white/10 rounded">Employees</a>
                <a href="{{ route('superadmin.settings') }}"           class="block px-3 py-2 text-sm text-white/80 hover:bg-white/10 rounded">Settings</a>
                <div class="px-3 pt-2 border-t border-white/20 mt-1">
                    <div class="text-white/60 text-xs mb-2">{{ $user['full_name'] }}</div>
                    <form method="post" action="{{ route('logout') }}">
                        @csrf
                        <button class="w-full border border-white/40 hover:bg-white/10 text-sm px-3 py-2 rounded-lg transition">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-screen-xl mx-auto px-4 py-6">
        @foreach(['success','error','info'] as $flashType)
            @if(session($flashType))
                <div class="mb-4 p-4 rounded-lg border text-sm {{ $flashPartial($flashType) }}">{{ session($flashType) }}</div>
            @endif
        @endforeach
        @if($errors->any())
            <div class="mb-4 p-4 rounded-lg border bg-red-50 border-red-200 text-red-800 text-sm">{{ $errors->first() }}</div>
        @endif
        @yield('content')
    </main>
</div>

@else
{{-- ─── Guest (login / forgot-password) ─── --}}
<main class="min-h-screen flex flex-col justify-center items-center p-4">
    @foreach(['success','error','info'] as $flashType)
        @if(session($flashType))
            @php
                $flashClass = $flashType === 'success'
                    ? 'bg-maroon-soft border-maroon/20 text-maroon-dark'
                    : ($flashType === 'error' ? 'bg-red-50 border-red-200 text-red-800' : 'bg-blue-50 border-blue-200 text-blue-800');
            @endphp
            <div class="w-full max-w-sm mb-4 p-4 rounded-lg border text-sm {{ $flashClass }}">
                {{ session($flashType) }}
            </div>
        @endif
    @endforeach
    @if($errors->any())
        <div class="w-full max-w-sm mb-4 p-4 rounded-lg border bg-red-50 border-red-200 text-red-800 text-sm">
            {{ $errors->first() }}
        </div>
    @endif
    @yield('content')
</main>
@endif

@stack('scripts')
</body>
</html>
