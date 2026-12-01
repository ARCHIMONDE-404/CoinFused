@php
    $navItems = [
        [
            'label' => 'Dashboard',
            'href' => route('dashboard'),
            'active' => request()->routeIs('dashboard'),
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6h-5v6H4a1 1 0 01-1-1v-9.5z" />',
        ],
        [
            'label' => 'Set Monthly Money',
            'href' => '/monthly-money',
            'active' => request()->is('monthly-money*'),
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 012-2h13a2 2 0 012 2v2h-5a2 2 0 000 4h5v4a2 2 0 01-2 2H5a2 2 0 01-2-2V7z" />',
        ],
        [
            'label' => 'Add Expense',
            'href' => '/expenses#add-expense',
            'active' => false,
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />',
        ],
        [
            'label' => 'View Expenses',
            'href' => '/expenses',
            'active' => request()->is('expenses*'),
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />',
        ],
        [
            'label' => 'Add Income',
            'href' => '/incomes#add-income',
            'active' => false,
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />',
        ],
        [
            'label' => 'View Income',
            'href' => '/incomes',
            'active' => request()->is('incomes*'),
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />',
        ],
        [
            'label' => 'Savings',
            'href' => '/savings',
            'active' => request()->is('savings*'),
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-2.21 0-4 1.343-4 3s1.79 3 4 3 4 1.343 4 3-1.79 3-4 3m0-12v12m0-15v3m0 12v2" />',
        ],
        [
            'label' => 'My Money Summary',
            'href' => route('dashboard') . '#money-summary',
            'active' => false,
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-6m4 6V7m4 10v-3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />',
        ],
    ];
@endphp

<!-- Desktop Left Sidebar -->
<aside class="hidden lg:flex lg:flex-col lg:w-64 lg:shrink-0 bg-gradient-to-b from-[#FCF9FF] to-[#F3EAFF] border-r border-plum-200/80 px-4 py-6 justify-between sticky top-0 h-screen print:hidden">
    <div>
        <a href="{{ route('dashboard') }}" class="flex items-center px-2 mb-7">
            <x-coinfused-logo size="md" />
        </a>

        <nav class="space-y-1.5">
            @foreach ($navItems as $item)
                <a href="{{ $item['href'] }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-full text-sm font-semibold transition duration-150 {{ $item['active']
                        ? 'bg-gradient-to-r from-plum-500 to-plum-600 text-white shadow-md shadow-plum-500/25'
                        : 'text-plum-800 hover:bg-plum-100/80 hover:text-plum-900' }}">
                    <svg class="w-4 h-4 shrink-0 {{ $item['active'] ? 'text-white' : 'text-plum-600' }}"
                         fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        {!! $item['icon'] !!}
                    </svg>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>
    </div>

    <div class="pt-4 border-t border-plum-200/70">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl border border-plum-300 bg-white/70 text-sm font-semibold text-plum-800 hover:bg-plum-100 transition">
                <svg class="w-4 h-4 text-plum-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1" />
                </svg>
                <span>Log Out</span>
            </button>
        </form>
    </div>
</aside>

<!-- Mobile Top Navigation Bar -->
<div class="lg:hidden fixed top-0 inset-x-0 z-30 bg-[#FAF7FF]/90 backdrop-blur-md border-b border-plum-200/80 px-4 h-16 flex items-center justify-between print:hidden">
    <button @click="sidebarOpen = true"
            type="button"
            aria-label="Open menu"
            class="p-2 rounded-xl text-plum-800 hover:bg-plum-100 transition">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
    </button>

    <a href="{{ route('dashboard') }}" class="flex items-center">
        <x-coinfused-logo size="sm" />
    </a>

    <div class="flex items-center gap-2">
        <a href="/monthly-money"
           title="Set Monthly Money"
           class="w-8 h-8 rounded-full bg-white border border-plum-200 flex items-center justify-center text-plum-600">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
        </a>

        <x-dropdown align="right" width="48">
            <x-slot name="trigger">
                <button class="w-8 h-8 rounded-full bg-gradient-to-br from-plum-500 to-plum-700 text-white flex items-center justify-center text-xs font-bold shadow-sm">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </button>
            </x-slot>

            <x-slot name="content">
                <div class="px-4 py-2 border-b border-gray-100">
                    <p class="text-xs text-gray-500">Signed in as</p>
                    <p class="text-sm font-semibold text-plum-900 truncate">{{ Auth::user()->name }}</p>
                </div>
                <x-dropdown-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-dropdown-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-dropdown-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-dropdown-link>
                </form>
            </x-slot>
        </x-dropdown>
    </div>
</div>

<!-- Mobile Slide-out Drawer -->
<div x-show="sidebarOpen"
     style="display: none;"
     class="lg:hidden fixed inset-0 z-50 flex print:hidden"
     role="dialog"
     aria-modal="true">
    <!-- Backdrop -->
    <div x-show="sidebarOpen"
         x-transition:enter="transition-opacity ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="sidebarOpen = false"
         class="fixed inset-0 bg-plum-900/40 backdrop-blur-[1px]"></div>

    <!-- Drawer Panel -->
    <div x-show="sidebarOpen"
         x-transition:enter="transition ease-out duration-200 transform"
         x-transition:enter-start="-translate-x-full"
         x-transition:enter-end="translate-x-0"
         x-transition:leave="transition ease-in duration-150 transform"
         x-transition:leave-start="translate-x-0"
         x-transition:leave-end="-translate-x-full"
         class="relative w-72 max-w-[82vw] bg-gradient-to-b from-[#FCF9FF] to-[#EFE5FE] h-full rounded-r-3xl shadow-2xl border-r border-plum-200 px-5 py-6 flex flex-col justify-between overflow-y-auto">
        <div>
            <div class="flex items-center justify-between mb-6">
                <a href="{{ route('dashboard') }}" @click="sidebarOpen = false">
                    <x-coinfused-logo size="sm" />
                </a>
                <button @click="sidebarOpen = false"
                        type="button"
                        aria-label="Close menu"
                        class="p-1.5 rounded-xl text-plum-700 hover:bg-plum-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <nav class="space-y-1.5">
                @foreach ($navItems as $item)
                    <a href="{{ $item['href'] }}"
                       @click="sidebarOpen = false"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-full text-sm font-semibold transition {{ $item['active']
                            ? 'bg-gradient-to-r from-plum-500 to-plum-600 text-white shadow-md shadow-plum-500/25'
                            : 'text-plum-800 hover:bg-plum-100/80' }}">
                        <svg class="w-4 h-4 shrink-0 {{ $item['active'] ? 'text-white' : 'text-plum-600' }}"
                             fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            {!! $item['icon'] !!}
                        </svg>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>
        </div>

        <div class="pt-5 mt-6 border-t border-plum-200">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl border border-plum-300 bg-white/80 text-sm font-semibold text-plum-800 hover:bg-plum-100 transition">
                    <svg class="w-4 h-4 text-plum-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1" />
                    </svg>
                    <span>Log Out</span>
                </button>
            </form>
        </div>
    </div>
</div>
