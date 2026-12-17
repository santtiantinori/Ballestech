@extends('store.layouts.app')

@section('title', 'Mi perfil | BallesTech')

@section('content')

<section class="px-4 py-10 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-5xl">

        {{-- Encabezado --}}
        <div class="mb-8">

            <h1 class="text-4xl font-black text-gray-900">
                👤 Mi perfil
            </h1>

            <p class="mt-2 text-gray-600">
                Administrá tus datos personales y la seguridad de tu cuenta.
            </p>

        </div>


        {{-- Mensaje de éxito --}}
        @if (session('success'))

            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-green-700">
                {{ session('success') }}
            </div>

        @endif


        <div class="grid gap-8 lg:grid-cols-2">

            {{-- DATOS PERSONALES --}}
            <div class="rounded-3xl border border-gray-200 bg-white p-8 shadow-sm">

                <div class="mb-6">

                    <h2 class="text-2xl font-black text-gray-900">
                        Datos personales
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        Actualizá la información asociada a tu cuenta.
                    </p>

                </div>


                <form
                    action="{{ route('store.profile.update') }}"
                    method="POST"
                    class="space-y-5"
                >

                    @csrf
                    @method('PATCH')


                    {{-- Nombre --}}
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
                            value="{{ old('name', $client->name) }}"
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            required
                        >

                        @error('name')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Apellido --}}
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
                            value="{{ old('last_name', $client->last_name) }}"
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            required
                        >

                        @error('last_name')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Email --}}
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
                            value="{{ old('email', $client->email) }}"
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            required
                        >

                        @error('email')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- DNI --}}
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
                            value="{{ old('dni', $client->dni) }}"
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            required
                        >

                        @error('dni')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Teléfono --}}
                    <div>

                        <label
                            for="phone"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Teléfono
                        </label>

                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            value="{{ old('phone', $client->phone) }}"
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >

                        @error('phone')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    <button
                        type="submit"
                        class="w-full rounded-xl bg-indigo-600 py-3 font-bold text-white transition hover:bg-indigo-700"
                    >
                        Guardar cambios
                    </button>

                </form>

            </div>


            {{-- SEGURIDAD --}}
            <div class="rounded-3xl border border-gray-200 bg-white p-8 shadow-sm">

                <div class="mb-6">

                    <h2 class="text-2xl font-black text-gray-900">
                        Seguridad
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        Cambiá la contraseña de tu cuenta.
                    </p>

                </div>


                <form
                    action="{{ route('store.profile.password') }}"
                    method="POST"
                    class="space-y-5"
                >

                    @csrf
                    @method('PATCH')


                    {{-- Contraseña actual --}}
                    <div>

                        <label
                            for="current_password"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Contraseña actual
                        </label>

                        <input
                            type="password"
                            id="current_password"
                            name="current_password"
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            required
                        >

                        @error('current_password')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Nueva contraseña --}}
                    <div>

                        <label
                            for="password"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Nueva contraseña
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            required
                        >

                        @error('password')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Confirmar contraseña --}}
                    <div>

                        <label
                            for="password_confirmation"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Confirmar nueva contraseña
                        </label>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            required
                        >

                    </div>


                    <button
                        type="submit"
                        class="w-full rounded-xl bg-gray-900 py-3 font-bold text-white transition hover:bg-gray-800"
                    >
                        Actualizar contraseña
                    </button>

                </form>

            </div>

        </div>

    </div>

</section>

@endsection