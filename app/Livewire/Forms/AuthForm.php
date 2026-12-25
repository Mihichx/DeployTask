<?php

namespace App\Livewire\Forms;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Form;
use App\Models\User;

class AuthForm extends Form
{
    public string $name = "";
    public string $login = "";
    public string $email = "";
    public string $password = "";
    public string $passwordConfirm = "";
    public bool $remember = true;

    public function authenticate(): void
    {
        $this->login = trim($this->login);
        $this->validate(
            [
                "login" => ["required", "string"],
                "password" => ["required", "string"],
            ],
            [
                "login.required" => "Введите логин или email",
                "password.required" => "Введите пароль",
            ],
        );

        $this->ensureIsNotRateLimited();

        $field = filter_var($this->login, FILTER_VALIDATE_EMAIL)
            ? "email"
            : "login";

        if (
            !Auth::attempt(
                [$field => $this->login, "password" => $this->password],
                $this->remember,
            )
        ) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                "form.login" =>
                    "Неверный логин или пароль. Попробуйте ещё раз!",
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    public function registration(): void
    {
        $this->name = trim($this->name);
        $this->login = trim($this->login);
        $this->email = trim($this->email);
        $this->validate(
            [
                "name" => ["required", "string", "min:2", "max:50"],
                "login" => [
                    "required",
                    "string",
                    "min:3",
                    "max:30",
                    "regex:/^[a-zA-Z0-9_-]+$/",
                    "unique:users,login",
                ],
                "email" => [
                    "required",
                    "string",
                    "email",
                    "max:255",
                    "unique:users,email",
                ],
                "password" => ["required", "string", "min:8"],
                "passwordConfirm" => ["required", "same:password"],
            ],
            [
                "name.required" => "Введите имя",
                "name.min" => "Имя должно быть не короче 2 символов",
                "login.required" => "Введите логин",
                "login.min" => "Логин должен быть не короче 3 символов",
                "login.regex" =>
                    "Логин может содержать только латинские буквы, цифры, дефис и подчёркивание",
                "login.unique" => "Этот логин уже занят",
                "email.required" => "Введите email",
                "email.email" => "Некорректный формат email",
                "email.unique" => "Этот email уже зарегистрирован",
                "password.required" => "Введите пароль",
                "password.min" => "Пароль должен содержать минимум 8 символов",
                "passwordConfirm.required" => "Подтвердите пароль",
                "passwordConfirm.same" => "Пароли не совпадают",
            ],
        );

        $user = User::create([
            "name" => $this->name,
            "login" => $this->login,
            "email" => $this->email,
            "password" => $this->password,
        ]);

        Auth::login($user, $this->remember);
    }

    protected function ensureIsNotRateLimited(): void
    {
        if (!RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));
        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            "form.login" => "Слишком много попыток входа. Попробуйте через {$seconds} сек.",
        ]);
    }

    protected function throttleKey(): string
    {
        return Str::transliterate(
            Str::lower($this->login) . "|" . request()->ip(),
        );
    }
}
