@extends('store.layouts.app')

@section('title', 'Ingresar | BallesTech')

@section('content')

<section class="px-4 py-16 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-md">

        <div class="rounded-2xl border border-gray-200 bg-white p-8 shadow-lg">

            <div class="mb-8 text-center">

                <h1 class="text-3xl font-black text-gray-900">
                    Bienvenido nuevamente
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    Ingresá a tu cuenta para continuar comprando.
                </p>

            </div>

            @if (session('success'))

                <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>

            @endif

            <form method="POST" action="{{ route('store.login.submit') }}" class="space-y-6">

                @csrf

                <div>

                    <label for="email" class="mb-2 block text-sm font-semibold text-gray-700">
                        Correo electrónico
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="ejemplo@correo.com"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                    >

                    @error('email')

                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>

                    @enderror

                </div>

                <div>

                    <label for="password" class="mb-2 block text-sm font-semibold text-gray-700">
                        Contraseña
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Ingresá tu contraseña"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                    >

                    @error('password')

                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>

                    @enderror

                </div>

                <a href="{{ route('store.password.request') }}" class="block text-sm font-semibold text-indigo-600 hover:text-indigo-700">
                    Olvidé mi contraseña
                </a>

                <div class="flex items-center">

                    <input
                        type="checkbox"
                        id="remember"
                        name="remember"
                        class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                    >

                    <label for="remember" class="ml-2 text-sm text-gray-600">
                        Recordarme
                    </label>

                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-indigo-600 px-5 py-3 font-bold text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                >
                    Ingresar
                </button>

            </form>

            <div class="mt-8 border-t border-gray-200 pt-6 text-center">

                <p class="text-sm text-gray-600">
                    ¿Todavía no tenés una cuenta?

                    <a
                        href="{{ route('store.register') }}"
                        class="font-semibold text-indigo-600 hover:text-indigo-700"
                    >
                        Registrate
                    </a>
                </p>

            </div>

        </div>

    </div>

</section>

@endsection
