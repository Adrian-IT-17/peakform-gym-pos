@if(session('success'))
    <div x-data="{ visible: true }" x-init="setTimeout(() => visible = false, 4500)" x-show="visible" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:leave="transition ease-in duration-200" x-transition:leave-end="opacity-0 translate-x-3" class="mb-5 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800 shadow-sm" role="status">
        <span class="mt-0.5 flex h-5 w-5 items-center justify-center rounded-full bg-emerald-600 text-xs text-white" aria-hidden="true">✓</span><span class="flex-1">{{ session('success') }}</span><button @click="visible = false" class="rounded p-0.5 text-emerald-700/60 transition hover:bg-emerald-100 hover:text-emerald-900" aria-label="Dismiss message">×</button>
    </div>
@endif
@if(session('error'))
    <div x-data="{ visible: true }" x-show="visible" x-transition class="mb-5 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800 shadow-sm" role="alert"><span aria-hidden="true">!</span><span class="flex-1">{{ session('error') }}</span><button @click="visible = false" class="rounded p-0.5 text-red-700/60 hover:bg-red-100 hover:text-red-900" aria-label="Dismiss message">×</button></div>
@endif
@if($errors->any())
    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 shadow-sm" role="alert"><p class="font-bold">Please correct the following:</p><ul class="mt-1 list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
