<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Grupo') }}: {{ $grupo->nombre }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900 dark:text-gray-100">
                <p><strong>Máximo de integrantes:</strong> {{ $grupo->max_integrantes }}</p>

                <div class="my-4">
                    @if($grupo->usuarios->firstWhere('id', auth()->id())->pivot->rol === 'admin')
                        <a class="underline mr-3" href="{{ route('grupos.edit', $grupo) }}">Editar grupo</a>
                    @endif
                    <a class="underline" href="{{ route('grupos.index') }}">Volver al listado</a>
                </div>

                <hr class="my-4 border-gray-200 dark:border-gray-700">

                <h3 class="font-semibold mb-2">Integrantes ({{ $grupo->usuarios->count() }})</h3>

                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-700">
                            <th class="py-2">Nombre</th>
                            <th class="py-2">Email</th>
                            <th class="py-2">Rol</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($grupo->usuarios as $usuario)
                            <tr class="border-b border-gray-100 dark:border-gray-700">
                                <td class="py-2">{{ $usuario->name }}</td>
                                <td class="py-2">{{ $usuario->email }}</td>
                                <td class="py-2">{{ $usuario->pivot->rol }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>