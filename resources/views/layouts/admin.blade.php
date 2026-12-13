<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Dashboard') | Divine Water</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">

    <div class="min-h-screen md:flex">

        <!-- Mobile Overlay -->
        <div id="sidebarOverlay"
            onclick="toggleSidebar()"
            class="fixed inset-0 z-40 hidden bg-slate-950/60 backdrop-blur-sm md:hidden">
        </div>

        <!-- Sidebar -->
        <aside id="adminSidebar"
            class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col border-r border-white/5 bg-slate-950 text-white transition-transform duration-300 md:sticky md:top-0 md:h-screen md:translate-x-0">

            <!-- Brand -->
            <div class="flex items-center justify-between border-b border-white/10 px-6 py-6">

                <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : '#' }}"
                    class="group">

                    <h1 class="text-2xl font-black tracking-tight text-white">
                        Divine<span class="text-cyan-400">Water.</span>
                    </h1>

                    <p class="mt-1 text-[10px] font-bold uppercase tracking-[0.25em] text-slate-500">
                        Business Management
                    </p>

                </a>

                <button onclick="toggleSidebar()"
                    aria-label="Close navigation"
                    class="rounded-lg px-2 py-1 text-2xl text-slate-400 transition hover:bg-white/10 hover:text-white md:hidden">
                    &times;
                </button>

            </div>

            <!-- Navigation -->
            <nav class="flex-1 space-y-7 overflow-y-auto px-4 py-6">

                @php
                $navigationGroups = [

                [
                    'heading' => 'Overview',
                    'items' => [
                        [
                            'name' => 'Dashboard',
                            'route' => 'admin.dashboard',
                            'active' => 'admin.dashboard',
                            'icon' => '◈',
                        ],
                    ],
                ],

                [
                    'heading' => 'Management',
                    'items' => [
                        [
                            'name' => 'Customers',
                            'route' => 'admin.customers.index',
                            'active' => 'admin.customers.*',
                            'icon' => '♙',
                        ],
                        [
                            'name' => 'Contact Enquiries',
                            'route' => 'admin.enquiries.index',
                            'active' => 'admin.enquiries.*',
                            'icon' => '✉',
                        ],
                        [
                            'name' => 'Products',
                            'route' => 'admin.products.index',
                            'active' => 'admin.products.*',
                            'icon' => '◉',
                        ],
                        [
                            'name' => 'Inventory',
                            'route' => 'admin.inventory.index',
                            'active' => 'admin.inventory.*',
                            'icon' => '▦',
                        ],
                    ],
                ],

                [
                    'heading' => 'Business Operations',
                    'items' => [
                        [
                            'name' => 'Orders',
                            'route' => 'admin.orders.index',
                            'active' => 'admin.orders.*',
                            'icon' => '▤',
                        ],
                        [
                            'name' => 'Sales',
                            'route' => 'admin.sales.index',
                            'active' => 'admin.sales.*',
                            'icon' => '₹',
                        ],
                        [
                            'name' => 'Payments',
                            'route' => 'admin.payments.index',
                            'active' => 'admin.payments.*',
                            'icon' => '◫',
                        ],
                        [
                            'name' => 'Expenses',
                            'route' => 'admin.expenses',
                            'active' => 'admin.expenses',
                            'icon' => '↗',
                        ],
                    ],
                ],

                [
                    'heading' => 'Analytics',
                    'items' => [
                        [
                            'name' => 'Reports',
                            'route' => 'admin.reports',
                            'active' => 'admin.reports',
                            'icon' => '▥',
                        ],
                    ],
                ],

                ];
                @endphp

                @foreach($navigationGroups as $group)

                <div>

                    <p class="mb-3 px-3 text-[10px] font-extrabold uppercase tracking-[0.2em] text-slate-500">
                        {{ $group['heading'] }}
                    </p>

                    <div class="space-y-1.5">

                        @foreach($group['items'] as $item)

                        @if(Route::has($item['route']))

                        @php
                            $isActive = request()->routeIs($item['active']);
                        @endphp

                        <a href="{{ route($item['route']) }}"
                            class="group relative flex items-center gap-3.5 rounded-xl px-4 py-3 text-sm font-semibold transition-all duration-200
                            {{ $isActive
                                ? 'bg-gradient-to-r from-blue-600 to-cyan-500 text-white shadow-lg shadow-blue-950/40'
                                : 'text-slate-400 hover:bg-white/[0.06] hover:text-white' }}">

                            <span class="flex h-6 w-6 items-center justify-center text-lg
                                {{ $isActive ? 'text-white' : 'text-slate-500 group-hover:text-cyan-400' }}">
                                {{ $item['icon'] }}
                            </span>

                            <span>{{ $item['name'] }}</span>

                            @if($isActive)
                            <span class="ml-auto h-1.5 w-1.5 rounded-full bg-white shadow-sm"></span>
                            @endif

                        </a>

                        @endif

                        @endforeach

                    </div>

                </div>

                @endforeach

                <!-- Quick Access -->
                <div>

                    <p class="mb-3 px-3 text-[10px] font-extrabold uppercase tracking-[0.2em] text-slate-500">
                        Quick Access
                    </p>

                    <a href="{{ route('home') }}"
                        target="_blank"
                        class="group flex items-center gap-3.5 rounded-xl px-4 py-3 text-sm font-semibold text-cyan-400 transition hover:bg-white/[0.06] hover:text-cyan-300">

                        <span class="flex h-6 w-6 items-center justify-center text-lg">
                            ↗
                        </span>

                        Visit Website

                    </a>

                </div>

            </nav>

            <!-- Sidebar Footer -->
            <div class="border-t border-white/10 p-5">

                <!-- Administrator Profile -->
                <div class="flex items-center gap-3 rounded-xl bg-white/[0.05] p-3">

                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-400 to-blue-600 text-sm font-black text-white shadow-lg shadow-blue-950/30">
                        DW
                    </div>

                    <div class="min-w-0">
                        <p class="truncate text-sm font-bold text-white">
                            {{ session('admin_name', 'Administrator') }}
                        </p>

                        <p class="mt-0.5 text-xs text-slate-500">
                            Management Account
                        </p>
                    </div>

                    <span class="ml-auto h-2 w-2 rounded-full bg-emerald-400"></span>

                </div>

                <!-- Logout Button -->
                <form action="{{ route('admin.logout') }}" method="POST" class="mt-4">
                    @csrf

                    <button type="submit"
                        onclick="return confirm('Are you sure you want to logout?')"
                        class="group flex w-full items-center gap-3 rounded-xl border border-red-500/10 bg-red-500/5 px-4 py-3 text-sm font-bold text-red-400 transition duration-200 hover:border-red-500/30 hover:bg-red-500/15 hover:text-red-300">

                        <svg class="h-5 w-5 transition group-hover:-translate-x-0.5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />

                        </svg>

                        <span>Logout</span>

                        <span class="ml-auto text-xs opacity-50 group-hover:opacity-100">
                            →
                        </span>

                    </button>

                </form>

                <p class="mt-5 text-center text-[10px] font-medium tracking-wide text-slate-600">
                    © {{ date('Y') }} Divine Water. All rights reserved.
                </p>

            </div>

        </aside>

        <!-- Main Area -->
        <main class="flex min-w-0 flex-1 flex-col">

            <!-- Top Header -->
            <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/90 shadow-sm shadow-slate-200/30 backdrop-blur-xl">

                <div class="flex min-h-[76px] items-center justify-between gap-4 px-5 md:px-8">

                    <!-- Left -->
                    <div class="flex min-w-0 items-center gap-4">

                        <button onclick="toggleSidebar()"
                            aria-label="Toggle navigation"
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-lg text-slate-700 shadow-sm transition hover:border-cyan-300 hover:bg-cyan-50 hover:text-cyan-700 md:hidden">
                            ☰
                        </button>

                        <div class="min-w-0">

                            <div class="flex items-center gap-2">

                                <span class="hidden h-2 w-2 rounded-full bg-cyan-500 sm:block"></span>

                                <h2 class="truncate text-lg font-black tracking-tight text-slate-900 md:text-xl">
                                    @yield('page-heading', 'Dashboard')
                                </h2>

                            </div>

                            <p class="mt-1 hidden text-xs font-medium text-slate-500 sm:block">
                                Manage your business with Divine Water.
                            </p>

                        </div>

                    </div>

                    <!-- Right -->
                    <div class="flex shrink-0 items-center gap-3">

                        <div class="hidden text-right sm:block">

                            <p class="text-sm font-bold text-slate-800">
                                Divine Water
                            </p>

                            <p class="mt-0.5 text-[11px] font-medium text-slate-500">
                                Admin Portal
                            </p>

                        </div>

                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-100 to-blue-100 text-sm font-black text-blue-700 ring-1 ring-blue-200/70">
                            DW
                        </div>

                    </div>

                </div>

            </header>

            <!-- Content -->
            <div class="flex-1 p-5 md:p-8">

                <!-- Success Message -->
                @if(session('success'))

                <div class="mb-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800 shadow-sm">

                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-100 font-bold">
                        ✓
                    </span>

                    <p class="pt-0.5 font-semibold">
                        {{ session('success') }}
                    </p>

                </div>

                @endif

                <!-- Error Message -->
                @if(session('error'))

                <div class="mb-6 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800 shadow-sm">

                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-red-100 font-bold">
                        !
                    </span>

                    <p class="pt-0.5 font-semibold">
                        {{ session('error') }}
                    </p>

                </div>

                @endif

                <!-- Validation Errors -->
                @if($errors->any())

                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-5 text-sm text-red-700 shadow-sm">

                    <p class="mb-2 font-bold">
                        Please check the following:
                    </p>

                    <ul class="list-inside list-disc space-y-1">

                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>

                @endif

                @yield('content')

            </div>

            <!-- Footer -->
            <footer class="border-t border-slate-200 bg-white px-5 py-5 md:px-8">

                <div class="flex flex-col items-center justify-between gap-2 text-center sm:flex-row sm:text-left">

                    <p class="text-xs font-medium text-slate-500">
                        © {{ date('Y') }} Divine Water Management System.
                    </p>

                    <p class="text-xs font-medium text-slate-400">
                        Designed for better business management.
                    </p>

                </div>

            </footer>

        </main>

    </div>

    <!-- Mobile Sidebar Script -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('sidebarOverlay');

            const isClosed = sidebar.classList.contains('-translate-x-full');

            sidebar.classList.toggle('-translate-x-full', !isClosed);
            overlay.classList.toggle('hidden', !isClosed);

            document.body.classList.toggle('overflow-hidden', isClosed);
        }

        // Close mobile sidebar with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const sidebar = document.getElementById('adminSidebar');
                const overlay = document.getElementById('sidebarOverlay');

                if (window.innerWidth < 768 && !sidebar.classList.contains('-translate-x-full')) {
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden');
                }
            }
        });
    </script>

</body>

</html>
