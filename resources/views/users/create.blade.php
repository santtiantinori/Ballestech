<x-app-layout>

<div class="py-6">

    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

        <div class="bg-white rounded-xl shadow p-8">

            <h2 class="text-2xl font-bold mb-6">
                👤 Nuevo usuario
            </h2>

            <form action="{{ route('users.store') }}" method="POST">

                @csrf

                <div class="space-y-5">

                    <div>
                        <label>Nombre</label>

                        <input
                            type="text"
                            name="name"
                            class="mt-1 w-full rounded-lg border-gray-300"
                            required>
                    </div>

                    <div>
                        <label>Email</label>

                        <input
                            type="email"
                            name="email"
                            class="mt-1 w-full rounded-lg border-gray-300"
                            required>
                    </div>

                    <div>
                        <label>Rol</label>

                        <select
                            name="role"
                            class="mt-1 w-full rounded-lg border-gray-300">

                            <option value="empleado">
                                Empleado
                            </option>

                            <option value="admin">
                                Administrador
                            </option>

                        </select>

                    </div>

                    <div>
                        <label>Contraseña</label>

                        <input
                            type="password"
                            name="password"
                            class="mt-1 w-full rounded-lg border-gray-300"
                            required>
                    </div>

                    <div>
                        <label>Confirmar contraseña</label>

                        <input
                            type="password"
                            name="password_confirmation"
                            class="mt-1 w-full rounded-lg border-gray-300"
                            required>
                    </div>

                </div>

                <div class="mt-8 flex gap-3">

                    <button
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg">

                        Guardar

                    </button>

                    <a
                        href="{{ route('users.index') }}"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg">

                        Cancelar

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

</x-app-layout>