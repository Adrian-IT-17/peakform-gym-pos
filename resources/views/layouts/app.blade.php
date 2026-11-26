<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#3643BA">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <title>@yield('title', 'Dashboard') · PeakForm Gym Gear</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="overflow-x-hidden">
<div class="app-progress" aria-hidden="true"></div>
<div x-data="{ open: false }" @keydown.escape.window="open = false" class="min-h-screen lg:flex">
    <header class="sticky top-0 z-40 flex items-center justify-between border-b border-white/10 bg-ink/95 px-4 py-3 text-white shadow-lg backdrop-blur-xl lg:hidden">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 font-black"><x-logo class="h-8 w-8" /> PeakForm</a>
        <button @click="open = !open" class="rounded-xl p-2 transition hover:bg-white/10 active:scale-95" aria-label="Toggle navigation" :aria-expanded="open">
            <svg class="h-6 w-6 transition-transform duration-300" :class="open && 'rotate-90'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path x-show="!open" stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/><path x-cloak x-show="open" stroke-linecap="round" stroke-width="2" d="M6 6l12 12M18 6 6 18"/></svg>
        </button>
    </header>

    <div x-cloak x-show="open" x-transition.opacity class="fixed inset-0 z-40 bg-slate-950/55 backdrop-blur-sm lg:hidden" @click="open = false" aria-hidden="true"></div>

    <aside :class="open ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-[min(19rem,86vw)] shrink-0 border-r border-white/5 bg-ink text-white shadow-2xl transition-transform duration-300 ease-out lg:w-64 lg:translate-x-0">
        <div class="flex h-full flex-col px-4 py-5">
            <a href="{{ route('dashboard') }}" class="mb-9 flex items-center gap-3 px-2"><x-logo class="h-10 w-10" /><span><strong class="block text-base font-black tracking-wide">PEAKFORM</strong><small class="text-[10px] font-bold uppercase tracking-[.2em] text-slate-400">Gym Gear POS</small></span></a>
            <p class="mb-2 px-3 text-[10px] font-black uppercase tracking-[.18em] text-slate-500">Workspace</p>
            <nav class="space-y-1" aria-label="Primary">
                <x-nav-link route="dashboard" label="Dashboard" icon="▦" />
                <x-nav-link route="sales.create" label="Record Sale" icon="＋" />
                <x-nav-link route="sales.index" label="Sales History" icon="≡" />
                <x-nav-link route="products.index" label="Products" icon="□" />
                <x-nav-link route="customers.index" label="Customers" icon="○" />
                <x-nav-link route="staff.index" label="Staff" icon="◇" />
            </nav>
            <div class="mt-auto border-t border-white/10 px-1 pt-5">
                <div class="mb-3 flex items-center gap-3">
                    <x-avatar :user="auth()->user()" class="h-10 w-10" />
                    <div class="min-w-0"><p class="truncate text-sm font-bold">{{ auth()->user()->full_name }}</p><p class="truncate text-xs text-slate-400">{{ '@'.auth()->user()->username }}</p></div>
                </div>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-left text-sm font-semibold text-slate-300 transition duration-200 hover:border-white/20 hover:bg-white/10 hover:text-white active:scale-[.98]">Sign out</button></form>
            </div>
        </div>
    </aside>

    <main class="min-w-0 flex-1 lg:ml-64">
        <div class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/75 px-4 py-3 backdrop-blur-xl sm:px-6 lg:px-8"><div class="mx-auto flex max-w-7xl items-center justify-between"><p class="text-[11px] font-black uppercase tracking-[.14em] text-slate-500">Store administration</p><span class="hidden items-center gap-2 text-xs font-semibold text-slate-500 sm:flex"><i class="status-dot h-2 w-2 rounded-full bg-emerald-500"></i> System operational</span></div></div>
        <div class="page-enter mx-auto max-w-7xl p-4 sm:p-6 lg:p-8">
            <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
                <div><p class="mb-1.5 text-[11px] font-black uppercase tracking-[.15em] text-brand">PeakForm / Admin</p><h1 class="text-2xl font-black tracking-[-.025em] text-slate-950 sm:text-3xl">@yield('heading', 'Dashboard')</h1></div>
                @yield('actions')
            </div>
            <x-flash />
            @yield('content')
        </div>
    </main>
</div>
</body>
</html>
