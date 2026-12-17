<x-app-layout>

    <div class="py-6">

        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white rounded-xl shadow p-8">

                <h2 class="text-2xl font-bold mb-6">
                    ✏️ Editar usuario
                </h2>

                @if($errors->any())
                    <div class="mb-6 rounded-lg border border-red-300 bg-red-100 px-4 py-3 text-red-700">
                        <ul class="list-disc pl-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('users.update', $user) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="space-y-5">

                        <div>
                            <label class="block font-medium text-gray-700">
                                Nombre
                            </label>

                            <input
                                type="text"
                                name="name"
                                value="{{ old('name', $user->name) }}"
                                class="mt-1 w-full rounded-lg border-gray-300"
                                required
                            >
                        </div>

                        <div>
                            <label class="block font-medium text-gray-700">
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                value="{{ old('email', $user->email) }}"
                                class="mt-1 w-full rounded-lg border-gray-300"
                                required
                            >
                        </div>

                        <div>
                            <label class="block font-medium text-gray-700">
                                Rol
                            </label>

                            <select
                                name="role"
                                class="mt-1 w-full rounded-lg border-gray-300"
                                required
                            >
                                <option
                                    value="empleado"
                                    @selected(old('role', $user->role) === 'empleado')
                                >
                                    Empleado
                                </option>

                                <option
                                    value="admin"
                                    @selected(old('role', $user->role) === 'admin')
                                >
                                    Administrador
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-medium text-gray-700">
                                Nueva contraseña
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="mt-1 w-full rounded-lg border-gray-300"
                            >

                            <p class="mt-1 text-sm text-gray-500">
                                Dejala vacía si no querés cambiarla.
                            </p>
                        </div>

                        <div>
                            <label class="block font-medium text-gray-700">
                                Confirmar nueva contraseña
                            </label>

                            <input
                                type="password"
                                name="password_confirmation"
                                class="mt-1 w-full rounded-lg border-gray-300"
                            >
                        </div>

                    </div>

                    <div class="mt-8 flex gap-3">

                        <button
                            type="submit"
                            class="rounded-lg bg-indigo-600 px-6 py-2 text-white hover:bg-indigo-700"
                        >
                            Guardar cambios
                        </button>

                        <a
                            href="{{ route('users.index') }}"
                            class="rounded-lg bg-gray-500 px-6 py-2 text-white hover:bg-gray-600"
                        >
                            Cancelar
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>