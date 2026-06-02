<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Equipamentos') }}
        </h2>
    </x-slot>
 
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <a href="{{ route('Equipamentos.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 mb-2">
                        💻 Adicione um novo Equipamento
                    </a>
                </div>
            </div>
        </div>
    </div>

    @forelse($equipamentos as $equipamento)
        <div class="py-2">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        
                        @if($equipamento->image)
                            <img src="{{ asset('uploads/' . $equipamento->image) }}" alt="{{ $equipamento->nome }}" class="max-w-xs h-48 object-contain bg-gray-50 rounded-lg mb-4 mx-auto shadow-sm">
                        @else
                            <div class="w-full h-48 bg-gray-200 rounded-lg mb-4 flex items-center justify-center">
                                <span class="text-gray-500">Sem imagem</span>
                            </div>
                        @endif

                        <div class="h-24 bg-gradient-to-r from-blue-500 to-purple-600 relative overflow-hidden flex items-end justify-between p-4 rounded-lg mb-4">
                            <div class="absolute inset-0 bg-black/20"></div>
                            
                            <h3 class="text-3xl font-bold text-white line-clamp-2 relative z-10">
                                {{ $equipamento->nome }}
                            </h3>

                            <div class="flex gap-2 relative z-10">
                                <a href="{{ route('Equipamentos.edit', $equipamento) }}" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-black font-semibold rounded-lg transition-colors">
                                    Editar
                                </a>
                                <form method="POST" action="{{ route('Equipamentos.destroy', $equipamento) }}" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Tem certeza?')" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg transition-colors">
                                        Deletar
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="mb-3">
                            <span class="inline-block px-3 py-1 text-xs font-semibold text-white bg-blue-600 rounded-full">
                                Tipo: {{ $equipamento->tipo->name ?? 'Não definido' }}
                            </span>
                        </div>

                        <div class="text-gray-700 dark:text-gray-300 mb-4 space-y-1">
                            <p class="text-lg"><strong>Fabricante:</strong> {{ $equipamento->fabricante }}</p>
                            
                            <p class="text-lg">
                                <strong>Processador:</strong> {{ $equipamento->processador ?? '-' }} | 
                                <strong>Memória RAM:</strong> {{ $equipamento->memoria_ram ?? '-' }}
                            </p>
                            
                            <p class="text-lg"><strong>Armazenamento:</strong> {{ $equipamento->armazenamento ?? '-' }} | <strong>Cor:</strong> {{ $equipamento->cor ?? '-' }}</p>
                            <hr class="my-2 border-gray-200">
                            
                            <p class="text-lg">
                                <strong>Estoque Atual:</strong>
                                <span class="{{ $equipamento->quantidade_estoque <= $equipamento->estoque_minimo_alerta ? 'text-red-600 font-bold' : 'text-green-600' }}">
                                    {{ $equipamento->quantidade_estoque }} unidades
                                </span>
                                (Mínimo exigido: {{ $equipamento->estoque_minimo_alerta }})
                            </p>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-4">
            <p class="text-center text-gray-500">Nenhum equipamento cadastrado no estoque.</p>
        </div>
    @endforelse
</x-app-layout>