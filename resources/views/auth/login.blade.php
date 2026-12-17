@extends('layouts.app')

@section('title', 'Вхід')

@section('content')
    <x-auth-shell kicker="Вхід" title="З поверненням">
        <form method="POST" action="{{ route('login') }}" class="space-y-5" novalidate>
            @csrf

            <div>
                <label for="email" class="label">Електронна пошта</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                       @class(['input', 'input-error' => $errors->has('email')]) placeholder="you@example.com">
                @error('email') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="label">Пароль</label>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                       @class(['input', 'input-error' => $errors->has('password')])>
                @error('password') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <label class="flex cursor-pointer items-center gap-2.5 text-sm text-fg-2">
                <input type="checkbox" name="remember" value="1" class="checkbox" @checked(old('remember'))> Запам'ятати мене
            </label>

            <button type="submit" class="btn btn-primary btn-lg w-full">Увійти <x-icon name="login" /></button>
        </form>

        <p class="mt-6 text-sm text-muted">Немає акаунта? <a href="{{ route('register') }}" class="link">Зареєструватися</a></p>

        @if ($demo)
            <div class="mt-10 border border-dashed border-line-2 p-4">
                <p class="mono-label">Демо-доступ · {{ app()->isLocal() ? 'лише локально' : 'дані скидаються автоматично' }}</p>
                <div class="mt-3 grid grid-cols-2 gap-2">
                    @foreach ($demo as $account)
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <input type="hidden" name="email" value="{{ $account['email'] }}">
                            <input type="hidden" name="password" value="{{ $demoPassword }}">
                            <button type="submit" class="btn btn-outline w-full">{{ $account['label'] }}</button>
                        </form>
                    @endforeach
                </div>
            </div>
        @endif
    </x-auth-shell>
@endsection
