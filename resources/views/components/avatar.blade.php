@props(['user', 'class' => 'h-10 w-10'])
@if($user->avatar)
    <img src="{{ Storage::url($user->avatar) }}" alt="{{ $user->full_name }}" {{ $attributes->merge(['class' => "$class rounded-full object-cover ring-2 ring-white/30"]) }}>
@else
    <span {{ $attributes->merge(['class' => "$class inline-flex items-center justify-center rounded-full bg-zinc-200 font-black text-zinc-800 ring-2 ring-white/20"]) }} aria-label="{{ $user->full_name }}">{{ Str::upper(Str::substr($user->full_name, 0, 1)) }}</span>
@endif
