<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Nuevo cliente
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Registrá los datos del cliente.
            </p>
        </div>
    </x-slot>

    <div class="py-12">

        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-xl bg-white shadow-sm">

                <form action="{{ route('clients.store') }}"
                      method="POST"
                      class="space-y-6 p-6">

                    @csrf

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">
                                Nombre
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                            @error('name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="last_name" class="block text-sm font-medium text-gray-700">
                                Apellido
                            </label>

                            <input
                                type="text"
                                id="last_name"
                                name="last_name"
                                value="{{ old('last_name') }}"
                                required
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                            @error('last_name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="email" class="block text-sm font-medium text-gray-700">
                                Email
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                            @error('email')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700">
                                Teléfono
                            </label>

                            <input
                                type="text"
                                id="phone"
                                name="phone"
                                value="{{ old('phone') }}"
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                            @error('phone')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="dni" class="block text-sm font-medium text-gray-700">
                                DNI
                            </label>

                            <input
                                type="text"
                                id="dni"
                                name="dni"
                                value="{{ old('dni') }}"
                                required
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                            @error('dni')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <fieldset class="grid gap-4 sm:grid-cols-2">
                        <legend class="mb-2 text-sm text-gray-600">
                            Completá la contraseña si el cliente va a ingresar a la tienda.
                        </legend>
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700">Contraseña (opcional)</label>
                            <input id="password" name="password" type="password" autocomplete="new-password"
                                   minlength="8" maxlength="72" class="mt-1 block w-full rounded-lg border-gray-300">
                            @error('password')
                                <p role="alert" class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirmar contraseña</label>
                            <input id="password_confirmation" name="password_confirmation" type="password"
                                   autocomplete="new-password" class="mt-1 block w-full rounded-lg border-gray-300">
                        </div>
                    </fieldset>

                    <div class="flex items-center">

                        <input
                            type="checkbox"
                            id="is_active"
                            name="is_active"
                            value="1"
                            checked
                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">

                        <label for="is_active" class="ml-2 text-sm text-gray-700">
                            Cliente activo
                        </label>

                    </div>

                    <hr>

<div>

    <a href="{{ route('clients.index') }}">
        Cancelar
    </a>

    <br><br>

<div class="flex justify-between items-center border-t pt-6">

    <a href="{{ route('clients.index') }}"
       class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100">
        Cancelar
    </a>

    <button
        type="submit"
        class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
        Guardar cliente
    </button>

</div>

</div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>
