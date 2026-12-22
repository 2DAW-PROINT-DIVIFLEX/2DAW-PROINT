<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Mis grupos') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900 dark:text-gray-100">

                @if(session('success'))
                    <p class="mb-4 text-sm text-green-600 dark:text-green-400">{{ session('success') }}</p>
                @endif

                @if(session('error'))
                    <p class="mb-4 text-sm text-red-600 dark:text-red-400">{{ session('error') }}</p>
                @endif

                <div class="mb-4">
                    <a href="{{ route('grupos.create') }}">
                        <x-primary-button type="button">Nuevo grupo</x-primary-button>
                    </a>
                </div>

                @if($grupos->isEmpty())
                    <p>Todavía no perteneces a ningún grupo.</p>
                @else
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b border-gray-200 dark:border-gray-700">
                                <th class="py-2">Nombre</th>
                                <th class="py-2">Integrantes</th>
                                <th class="py-2">Mi rol</th>
                                <th class="py-2">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($grupos as $grupo)
                                <tr class="border-b border-gray-100 dark:border-gray-700">
                                    <td class="py-2">
                                        <a class="underline" href="{{ route('grupos.show', $grupo) }}">{{ $grupo->nombre }}</a>
                                    </td>
                                    <td class="py-2">{{ $grupo->usuarios_count }} / {{ $grupo->max_integrantes }}</td>
                                    <td class="py-2">{{ $grupo->pivot->rol }}</td>
                                    <td class="py-2">
                                        @if($grupo->pivot->rol === 'admin')
                                            <a class="underline mr-3" href="{{ route('grupos.edit', $grupo) }}">Editar</a>

                                            <button type="button" class="boton-borrar underline text-red-600"
                                                data-url="{{ route('grupos.destroy', $grupo) }}"
                                                data-nombre="{{ $grupo->nombre }}">Eliminar</button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>

    <dialog id="modal-borrar" class="rounded-lg p-6 w-full max-w-md bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 backdrop:bg-black/50">
        <form id="form-borrar" method="POST">
            @csrf
            @method('DELETE')

            <h3 class="text-lg font-semibold">¿Eliminar este grupo?</h3>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                Se eliminará <strong id="nombre-borrar"></strong> para todos sus integrantes. Esta acción no se puede deshacer.
            </p>

            <div class="mt-6 flex justify-end gap-3">
                <x-secondary-button type="button" id="cancelar-borrar">Cancelar</x-secondary-button>
                <x-danger-button>Eliminar</x-danger-button>
            </div>
        </form>
    </dialog>
</x-app-layout>