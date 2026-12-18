<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Editar grupo') }}: {{ $grupo->nombre }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('grupos.update', $grupo) }}" method="POST" class="max-w-xl space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="nombre" value="Nombre" />
                        <x-text-input id="nombre" name="nombre" type="text" class="mt-1 block w-full" :value="old('nombre', $grupo->nombre)" required autofocus />
                        <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="max_integrantes" value="Máximo de integrantes (2-50)" />
                        <x-text-input id="max_integrantes" name="max_integrantes" type="number" min="2" max="50" class="mt-1 block w-full" :value="old('max_integrantes', $grupo->max_integrantes)" required />
                        <x-input-error :messages="$errors->get('max_integrantes')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>Actualizar</x-primary-button>
                        <a class="underline text-sm text-gray-600 dark:text-gray-400" href="{{ route('grupos.index') }}">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>