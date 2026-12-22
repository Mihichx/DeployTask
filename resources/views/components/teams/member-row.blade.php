@props([
    'name' => 'Иван Иванов',
    'login' => 'owner_ivan',
    'avatar' => null,
    'statusColor' => 'bg-emerald-500', // из user_statuses.color
    'roleName' => 'Owner',             // из roles.name
    'roleColor' => '#e85d4a',          // из roles.color
])

<div class="flex items-center justify-between py-3 first:pt-0 last:pb-0">
    <div class="flex items-center gap-3">
        <div class="relative flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#e85d4a] text-xs font-bold text-white">
            @if ($avatar)
                <img src="{{ $avatar }}" alt="{{ $name }}" class="h-full w-full rounded-full object-cover">
            @else
                {{ mb_substr($name, 0, 1) }}
            @endif
            
            {{-- Индикатор статуса пользователя (user_statuses) --}}
            <span class="absolute bottom-0 right-0 h-2.5 w-2.5 rounded-full border-2 border-zinc-900 {{ $statusColor }}"></span>
        </div>

        <div>
            <div class="text-xs font-medium text-zinc-100">{{ $name }}</div>
            <div class="text-[11px] text-zinc-500">{{ '@' . $login }}</div>
        </div>
    </div>

    {{-- Бейдж роли с динамическим цветом из roles.color --}}
    <span class="rounded border px-2 py-0.5 text-[10px] font-medium uppercase tracking-wide"
          style="border-color: {{ $roleColor }}40; background-color: {{ $roleColor }}15; color: {{ $roleColor }};">
        {{ $roleName }}
    </span>
</div>
