@extends('store.layouts.app')

@section('title', 'Recuperar contraseña | BallesTech')

@section('content')
<section class="px-4 py-16">
    <div class="mx-auto max-w-md rounded-2xl border border-gray-200 bg-white p-8 shadow-lg">
        <h1 class="mb-5 text-2xl font-bold text-gray-900">{{ isset($token) ? 'Elegí una nueva contraseña' : 'Recuperá tu contraseña' }}</h1>

        @if (session('status'))
            <p role="status" class="mb-4 rounded-lg bg-indigo-50 p-3 text-sm text-indigo-700">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route(isset($token) ? 'store.password.update' : 'store.password.email') }}" class="space-y-4">
            @csrf

            @isset($token)
                <input type="hidden" name="token" value="{{ $token }}">
                @error('token') <p role="alert" class="text-sm text-red-600">{{ $message }}</p> @enderror
            @endisset

            <label for="email" class="block text-sm font-semibold">Correo electrónico</label>
            <input id="email" name="email" type="email" value="{{ old('email', $email ?? '') }}" required
                   autocomplete="email" class="w-full rounded-xl border-gray-300 px-4 py-3">
            @error('email') <p role="alert" class="text-sm text-red-600">{{ $message }}</p> @enderror

            @isset($token)
                <label for="password" class="block text-sm font-semibold">Nueva contraseña (mínimo 8 caracteres)</label>
                <input id="password" name="password" type="password" required minlength="8" maxlength="72"
                       autocomplete="new-password" class="w-full rounded-xl border-gray-300 px-4 py-3">
                @error('password') <p role="alert" class="text-sm text-red-600">{{ $message }}</p> @enderror

                <label for="password_confirmation" class="block text-sm font-semibold">Confirmá la contraseña</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required
                       autocomplete="new-password" class="w-full rounded-xl border-gray-300 px-4 py-3">
            @endisset

            <button type="submit" class="w-full rounded-xl bg-indigo-600 px-5 py-3 font-bold text-white hover:bg-indigo-700">
                {{ isset($token) ? 'Guardar contraseña' : 'Enviar enlace' }}
            </button>
        </form>

        <div class="mt-5 flex flex-wrap gap-4 text-sm font-semibold text-indigo-600">
            <a href="{{ route('store.login') }}">Volver a iniciar sesión</a>
            @isset($token)
                <a href="{{ route('store.password.request') }}">Solicitar otro enlace</a>
            @endisset
        </div>
    </div>
</section>
@endsection
