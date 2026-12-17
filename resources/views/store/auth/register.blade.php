@extends('store.layouts.app')

@section('title', 'Registrarse | BallesTech')

@section('content')

<section class="px-4 py-16 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-lg">

        <div class="rounded-2xl border border-gray-200 bg-white p-8 shadow-lg">

            <div class="mb-8 text-center">

                <h1 class="text-3xl font-black text-gray-900">
                    Crear una cuenta
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    Registrate para comprar y consultar tus pedidos.
                </p>

            </div>

            <form
                method="POST"
                action="{{ route('store.register.submit') }}"
                class="space-y-5"
            >

                @csrf

                <div class="grid gap-5 sm:grid-cols-2">

                    <div>

                        <label
                            for="name"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Nombre
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            autocomplete="given-name"
                            placeholder="Tu nombre"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                        >

                        @error('name')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    <div>

                        <label
                            for="last_name"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Apellido
                        </label>

                        <input
                            type="text"
                            id="last_name"
                            name="last_name"
                            value="{{ old('last_name') }}"
                            required
                            autocomplete="family-name"
                            placeholder="Tu apellido"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                        >

                        @error('last_name')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                </div>

                <div>

                    <label
                        for="email"
                        class="mb-2 block text-sm font-semibold text-gray-700"
                    >
                        Correo electrónico
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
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

                    <label
                        for="dni"
                        class="mb-2 block text-sm font-semibold text-gray-700"
                    >
                        DNI
                    </label>

                    <input
                        type="text"
                        id="dni"
                        name="dni"
                        value="{{ old('dni') }}"
                        required
                        placeholder="Ejemplo: 40123456"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                    >

                    @error('dni')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <div>

                    <label
                        for="password"
                        class="mb-2 block text-sm font-semibold text-gray-700"
                    >
                        Contraseña
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        placeholder="Mínimo 8 caracteres"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                    >

                    @error('password')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <div>

                    <label
                        for="password_confirmation"
                        class="mb-2 block text-sm font-semibold text-gray-700"
                    >
                        Confirmar contraseña
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        placeholder="Repetí tu contraseña"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                    >

                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-indigo-600 px-5 py-3 font-bold text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                >
                    Crear cuenta
                </button>

            </form>

            <div class="mt-8 border-t border-gray-200 pt-6 text-center">

                <p class="text-sm text-gray-600">
                    ¿Ya tenés una cuenta?

                    <a
                        href="{{ route('store.login') }}"
                        class="font-semibold text-indigo-600 hover:text-indigo-700"
                    >
                        Ingresá
                    </a>
                </p>

            </div>

        </div>

    </div>

</section>

@endsection
