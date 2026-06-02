<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tipo de Equipamentos') }}
        </h2>
    </x-slot>
    <button class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 mb-6">
    <a href="{{ route('TipoEquipamentos.create') }}">➕ Adicione um novo tipo</a>
</button>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <table class="min-w-full border-collapse border border-gray-300">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border border-gray-300 px-6 py-3">Name</th>
                                <th class="border border-gray-300 px-6 py-3">Editar</th>
                                <th class="border border-gray-300 px-6 py-3">Deletar</th>

                            </tr>
                        </thead>

                        <tbody class="bg-white">
    @foreach ($tipoEquipamentos as $tipo)
        <tr>
            <td class="border border-gray-300 px-6 py-4">
                {{ $tipo->name }}
            </td>

            <td class="border border-gray-300 px-6 py-4">
                <div class="flex gap-4">
                    <a href="{{ route('TipoEquipamentos.edit', ['TipoEquipamento' => $tipo->id]) }}" class="text-indigo-600 hover:text-indigo-900">
                        Editar
                    </a>
                </td> <td> 
                    <form method="POST" action="{{ route('TipoEquipamentos.destroy', ['TipoEquipamento' => $tipo->id]) }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Tem certeza?')" class="text-red-600 hover:text-red-900">
                            Deletar
                        </button>
                    </form>
                </div>
            </td>
        </tr>
    @endforeach
</tbody>
</form>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>