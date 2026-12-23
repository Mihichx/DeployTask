<?php

use App\Livewire\Forms\LoginForm;
use App\Models\LoginPhrase;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;
    public array $phrases = [];

    public function mount(): void
    {
        $this->phrases = LoginPhrase::where('is_active', true)->pluck('text')->toArray();
    }

    public function login(): void
    {
        $this->form->authenticate();

        session()->regenerate();

        $this->redirect('/', navigate: true);
    }
};
?>

<div class="w-full max-w-sm">
    <!-- Логотип и приветствие -->
    <div class="mb-4 text-center">
        <div
            class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-zinc-900/80 shadow-xl shadow-red-600/10">
            <img src="{{ Vite::asset('resources/img/logo.svg') }}" alt="DeployTask" class="h-9 w-9 object-contain">
        </div>

        <h1 class="text-2xl font-bold tracking-tight text-white">
            Deploy<span class="text-red-500">Task</span>
        </h1>

        <div wire:ignore x-data="phraseRotator(@js($this->phrases))" class="mt-2 min-h-11 flex items-center justify-center px-2">
            <p x-text="phrases[currentIndex]"
                :class="visible ? 'opacity-100 translate-y-0 scale-100' : 'opacity-0 translate-y-2 scale-95'"
                class="text-sm text-zinc-400 transition-all duration-300 ease-out"></p>
        </div>
    </div>

    <!-- Форма входа -->
    <div class="space-y-4 rounded-2xl bg-zinc-900/60 p-6 shadow-2xl backdrop-blur-sm">
        <form wire:submit="login" class="space-y-4">

            <x-ui.input label="Логин или Email" name="form.login" wire:model="form.login"
                placeholder="owner_ivan или owner@example.com" autofocus />

            <x-ui.input type="password" label="Пароль" name="form.password" wire:model="form.password"
                placeholder="Минимум 8 символов" />

            <div class="flex items-center justify-between pt-1">
                <label class="flex cursor-pointer items-center gap-2 text-xs text-zinc-400 hover:text-zinc-200">
                    <x-ui.input type="checkbox" name="form.remember" wire:model="form.remember" />
                    <span>Запомнить меня</span>
                </label>
            </div>

            <x-ui.button target="login" loading-text="Входим..." class="w-full">
                Войти
            </x-ui.button>
        </form>
        <x-layouts.nav-link center href="/register" :active="request()->is('metrics*')" :navigate="false">
            Регистрация
        </x-layouts.nav-link>
    </div>

    <!-- Подсказка (показываем только в local-окружении) -->
    @env('local')
        <div class="mt-6 rounded-xl border border-zinc-800/60 bg-zinc-900/30 p-3 text-center text-xs text-zinc-500">
            Тестовый вход: <span class="font-mono text-zinc-300">owner_ivan</span> / <span
                class="font-mono text-zinc-300">password</span>
        </div>
    @endenv
</div>
