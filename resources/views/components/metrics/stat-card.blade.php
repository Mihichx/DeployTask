@props([
    'label' => 'Всего времени',
    'value' => '42 ч 30 м',
    'subtext' => '+12% к прошлой неделе',
    'accent' => 'text-white', // text-white | text-emerald-400 | text-amber-400 | text-rose-400
])

<div class="rounded-xl border border-zinc-800 bg-zinc-900/50 p-4">
    <div class="text-xs text-zinc-400">{{ $label }}</div>
    <div class="mt-2 text-2xl font-bold tracking-tight {{ $accent }}">{{ $value }}</div>
    @if ($subtext)
        <div class="mt-1 text-[11px] text-zinc-500">{{ $subtext }}</div>
    @endif
</div>
