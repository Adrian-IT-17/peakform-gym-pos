@props(['class' => 'h-10 w-10'])
<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 48 48" role="img" aria-label="PeakForm logo">
    <defs><linearGradient id="peakform-metal" x1="4" y1="4" x2="44" y2="44"><stop stop-color="#3f4248"/><stop offset=".48" stop-color="#181a1e"/><stop offset="1" stop-color="#050607"/></linearGradient></defs>
    <rect width="48" height="48" rx="9" fill="url(#peakform-metal)"/><path d="M10 27h5v-6h4v14h-4v-5h-5v-3Zm28 0h-5v-6h-4v14h4v-5h5v-3ZM19 26h10v4H19v-4Z" fill="#f4f4f5"/><path d="m17 19 7-7 7 7h-5v5h-4v-5h-5Z" fill="#f4f4f5"/><path d="M7 8h14" stroke="white" stroke-opacity=".22" stroke-width="1"/>
</svg>
