<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#3643BA"><link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml"><title>Sign in · PeakForm Gym Gear</title>@vite(['resources/css/app.css', 'resources/js/app.js'])</head>
<body class="min-h-screen bg-ink">
<div class="app-progress" aria-hidden="true"></div>
<main class="grid min-h-screen lg:grid-cols-[1.1fr_.9fr]">
    <section class="relative hidden flex-col justify-between overflow-hidden border-r border-white/10 bg-ink p-12 text-white lg:flex xl:p-16">
        <div class="absolute -right-32 top-1/3 h-96 w-96 rounded-full bg-white/5 blur-3xl"></div>
        <div class="absolute inset-0 opacity-[.04]" style="background-image:linear-gradient(rgba(255,255,255,.8) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.8) 1px,transparent 1px);background-size:44px 44px"></div>
        <a class="relative flex items-center gap-3"><x-logo class="h-11 w-11" /><span><strong class="block text-base font-black tracking-[.08em]">PEAKFORM</strong><small class="text-[10px] font-bold uppercase tracking-[.2em] text-slate-500">Gym Gear POS</small></span></a>
        <div class="relative max-w-2xl"><div class="mb-7 h-px w-24 origin-left animate-[pulse_3s_ease-in-out_infinite] bg-gradient-to-r from-white via-zinc-400 to-transparent"></div><p class="reveal mb-4 text-xs font-black uppercase tracking-[.3em] text-zinc-400">Store command center</p><h1 class="reveal text-5xl font-black leading-[1.05] tracking-[-.04em] xl:text-6xl" style="--reveal-delay: 80ms">Control the floor.<br><span class="text-zinc-600">Own every sale.</span></h1><p class="reveal mt-7 max-w-lg text-base leading-7 text-zinc-400" style="--reveal-delay: 160ms">A focused workspace for inventory, customers, staff, and checkout—built for decisive store operations.</p></div>
        <div class="relative flex gap-7 text-[10px] font-black uppercase tracking-[.16em] text-slate-500"><span>Inventory</span><span>Sales</span><span>Operations</span></div>
    </section>
    <section class="flex items-center justify-center bg-[#e9eae8] p-5 sm:p-10">
        <div class="reveal w-full max-w-md rounded-2xl border border-zinc-300/80 bg-[#f9f9f7] p-7 shadow-[0_20px_60px_rgba(9,10,12,.14)] sm:p-10">
            <div class="mb-8 flex items-center gap-3 lg:hidden"><x-logo class="h-10 w-10" /><span class="text-base font-black tracking-wider text-ink">PEAKFORM</span></div>
            <p class="text-[11px] font-black uppercase tracking-[.18em] text-brand">Secure staff access</p><h2 class="mt-2 text-3xl font-black tracking-[-.03em] text-slate-950">Welcome back.</h2><p class="mt-3 text-sm leading-6 text-slate-500">Enter your credentials to open the admin workspace.</p>
            <div class="mt-7"><x-flash /></div>
            <form method="POST" action="{{ route('login.store') }}" class="mt-7 space-y-5">@csrf
                <div><label for="username" class="label">Username</label><input id="username" name="username" value="{{ old('username') }}" class="field" autocomplete="username" autofocus required><x-input-error name="username" /></div>
                <div><label for="password" class="label">Password</label><input id="password" name="password" type="password" class="field" autocomplete="current-password" required><x-input-error name="password" /></div>
                <button class="btn-primary w-full py-3">Enter workspace <span class="ml-2">→</span></button>
            </form>
            <div class="mt-8 flex items-center justify-between border-t border-slate-100 pt-5 text-[10px] font-bold uppercase tracking-[.12em] text-slate-400"><span>Authorized staff only</span><span class="flex items-center gap-1.5"><i class="h-1.5 w-1.5 rounded-full bg-emerald-500"></i> Secure</span></div>
        </div>
    </section>
</main>
</body></html>
