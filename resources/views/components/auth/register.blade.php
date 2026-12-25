<?php

use App\Livewire\Forms\AuthForm;
use App\Models\LoginPhrase;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public AuthForm $form;
    public array $phrases = [];

    public function mount(): void
    {
        $this->phrases = LoginPhrase::where('is_active', true)->pluck('text')->toArray();
    }

    public function register(): void
    {
        $this->form->registration();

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

    <!-- Форма регистрации -->
    <div class="space-y-4 rounded-2xl bg-zinc-900/60 p-6 shadow-2xl backdrop-blur-sm">
        <form wire:submit="register" class="space-y-4">

            <x-ui.input label="Имя" name="form.name" wire:model="form.name" placeholder="Иван Иванов" autofocus />

            <x-ui.input label="Логин" name="form.login" wire:model="form.login" placeholder="owner_ivan" />

            <x-ui.input type="email" label="Email" name="form.email" wire:model="form.email" placeholder="owner@example.com" />

            <x-ui.input type="password" label="Пароль" name="form.password" wire:model="form.password" placeholder="Минимум 8 символов" />

            <x-ui.input type="password" label="Повторите пароль" name="form.passwordConfirmation" wire:model="form.passwordConfirm"
                placeholder="Ещё раз пароль" />

            <div class="pt-1">
                <x-ui.button target="register" loading-text="Создаём аккаунт..." class="w-full">
                    Зарегистрироваться
                </x-ui.button>
            </div>
        </form>

        <x-layouts.nav-link center href="/login" :active="false" :navigate="true">
            Уже есть аккаунт? Войти
        </x-layouts.nav-link>
    </div>
</div>
