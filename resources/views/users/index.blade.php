<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 rounded-lg bg-green-100 border border-green-300 text-green-700 px-4 py-3">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 rounded-lg bg-red-100 border border-red-300 text-red-700 px-4 py-3">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white rounded-xl shadow">

                <div class="p-6 border-b flex justify-between items-center">

                    <div>
                        <h2 class="text-2xl font-bold">
                            👤 Usuarios
                        </h2>

                        <p class="text-gray-500 mt-1">
                            Administración de usuarios del sistema.
                        </p>
                    </div>

                    <a href="{{ route('users.create') }}"
                       class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg">
                        + Nuevo usuario
                    </a>

                </div>

                <table class="min-w-full">

                    <thead class="bg-gray-100">

                        <tr>
                            <th class="px-6 py-3 text-left">Nombre</th>
                            <th class="px-6 py-3 text-left">Email</th>
                            <th class="px-6 py-3 text-left">Rol</th>
                            <th class="px-6 py-3 text-center">Acciones</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($users as $user)

                            <tr class="border-b">

                                <td class="px-6 py-4">
                                    {{ $user->name }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $user->email }}
                                </td>

                                <td class="px-6 py-4">

                                    @if($user->role == 'admin')

                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                            Administrador
                                        </span>

                                    @else

                                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">
                                            Empleado
                                        </span>

                                    @endif

                                </td>

                                <td class="px-6 py-4 text-center">

                                    <a href="{{ route('users.edit', $user) }}"
                                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">
                                        Editar
                                    </a>

                                    @if(auth()->id() != $user->id)

                                        <form action="{{ route('users.destroy', $user) }}"
                                              method="POST"
                                              class="inline">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                onclick="return confirm('¿Eliminar usuario?')"
                                                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">

                                                Eliminar

                                            </button>

                                        </form>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4" class="text-center py-8 text-gray-500">
                                    No hay usuarios registrados.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

                <div class="p-6">
                    {{ $users->links() }}
                </div>

            </div>

        </div>
    </div>
</x-app-layout>