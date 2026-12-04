@php($selectedDashboardMonth = request()->routeIs('dashboard') && is_string(request()->query('month')) ? request()->query('month') : null)

<div x-data="{ open: false }" @keydown.escape.window="open = false" class="relative">
    <button
        type="button"
        @click="open = !open"
        :aria-expanded="open.toString()"
        aria-haspopup="menu"
        aria-label="Open print options"
        title="Print options"
        class="flex h-9 w-9 items-center justify-center rounded-full border border-plum-200 bg-white/90 text-plum-600 shadow-sm transition hover:bg-plum-100"
    >
        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 9V4h12v5M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2M6 14h12v6H6z" />
            <path stroke-linecap="round" d="M18 12h.01" />
        </svg>
    </button>

    <div
        x-show="open"
        x-transition.origin.top.right
        @click.outside="open = false"
        style="display: none;"
        role="menu"
        aria-label="Print options"
        class="absolute right-0 top-full z-50 mt-3 w-72 max-w-[calc(100vw-2rem)] rounded-2xl border border-plum-200 bg-white p-3 shadow-xl shadow-plum-900/15"
    >
        <p class="px-2 pb-2 text-xs font-bold uppercase tracking-[0.16em] text-plum-500">Print Options</p>
        @foreach ([['expenses', 'Expenses', 'Print your expense list'], ['income', 'Income', 'Print your income records'], ['summary', 'Money Summary', 'Print your money summary']] as [$category, $label, $description])
            <a href="{{ route('print.preview', ['category' => $category, 'month' => $selectedDashboardMonth]) }}"
               @click="open = false"
               role="menuitem"
               class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-plum-900 transition hover:bg-plum-50 focus:bg-plum-50 focus:outline-none">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-plum-100 text-plum-600">
                    @if ($category === 'summary')
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5m0 14h16M8 15v-4m4 4V7m4 8v-6" /></svg>
                    @elseif ($category === 'income')
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19V5m-6 6 6-6 6 6" /></svg>
                    @else
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 4h14l-1 16-6-3-6 3L5 4Z" /></svg>
                    @endif
                </span>
                <span class="min-w-0">
                    <span class="block text-sm font-bold">{{ $label }}</span>
                    <span class="block text-xs text-plum-500">{{ $description }}</span>
                </span>
            </a>
        @endforeach
    </div>
</div>
