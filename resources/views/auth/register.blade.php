@extends('layouts.app')

@section('title', 'Реєстрація')

@section('content')
    <x-auth-shell kicker="Новий акаунт" title="Приєднуйся">
        <form method="POST" action="{{ route('register') }}" class="space-y-5" novalidate>
            @csrf

            <div>
                <label for="name" class="label">Ім'я та прізвище</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" maxlength="100"
                       @class(['input', 'input-error' => $errors->has('name')]) placeholder="Олена Коваль">
                @error('name') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="label">Електронна пошта</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                       @class(['input', 'input-error' => $errors->has('email')]) placeholder="you@example.com">
                @error('email') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="password" class="label">Пароль</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password"
                           @class(['input', 'input-error' => $errors->has('password')])>
                </div>
                <div>
                    <label for="password_confirmation" class="label">Повторіть пароль</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="input">
                </div>
            </div>
            @error('password')
                <p class="field-error -mt-2">{{ $message }}</p>
            @else
                <p class="hint -mt-2">Щонайменше 8 символів, літери й цифри.</p>
            @enderror

            <button type="submit" class="btn btn-primary btn-lg w-full">Створити акаунт <x-icon name="arrow-right" /></button>
        </form>

        <p class="mt-6 text-sm text-muted">Вже є акаунт? <a href="{{ route('login') }}" class="link">Увійти</a></p>
    </x-auth-shell>
@endsection
