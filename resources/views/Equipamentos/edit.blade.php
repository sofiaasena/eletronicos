<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Equipamento') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form method="POST" action="{{ route('Equipamentos.update', $Equipamento) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div>
                            <div class="mt-2 mb-2">
                                <label for="nome">Nome:</label>
                            </div>
                            <input type="text" name="nome" id="nome" value="{{ $Equipamento->nome }}" required class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        </div>

                        <div>
                            <div class="mt-2 mb-2">
                                <label for="fabricante">Fabricante:</label>
                            </div>
                            <input type="text" name="fabricante" id="fabricante" value="{{ $Equipamento->fabricante }}" required class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <div class="mt-2 mb-2">
                                    <label for="processador">Processador:</label>
                                </div>
                                <input type="text" name="processador" id="processador" value="{{ $Equipamento->processador }}" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            </div>
                            <div>
                                <div class="mt-2 mb-2">
                                    <label for="memoria_ram">Memória RAM:</label>
                                </div>
                                <input type="text" name="memoria_ram" id="memoria_ram" value="{{ $Equipamento->memoria_ram }}" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            </div>
                        </div>

                        <div>
                            <div class="mt-2 mb-2">
                                <label for="armazenamento">Armazenamento:</label>
                            </div>
                            <input type="text" name="armazenamento" id="armazenamento" value="{{ $Equipamento->armazenamento }}" required class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        </div>

                        <div>
                            <div class="mt-2 mb-2">
                                <label for="cor">Cor:</label>
                            </div>
                            <input type="text" name="cor" id="cor" value="{{ $Equipamento->cor }}" required class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        </div>

                        <div>
                            <div class="mt-2 mb-2">
                                <label for="quantidade_estoque">Quantidade em Estoque:</label>
                            </div>
                            <input type="number" name="quantidade_estoque" id="quantidade_estoque" value="{{ $Equipamento->quantidade_estoque }}" min="0" required class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        </div>

                        <div>
                            <div class="mt-2 mb-2">
                                <label for="estoque_minimo_alerta">Estoque Mínimo:</label>
                            </div>
                            <input type="number" name="estoque_minimo_alerta" id="estoque_minimo_alerta" value="{{ $Equipamento->estoque_minimo_alerta }}" min="0" required class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        </div>

                        <div class="mt-4 mb-4">
                            <div class="mb-2">
                                <label for="image" class="block text-sm font-medium text-gray-700">Imagem do Produto:</label>
                            </div>

                            @if($Equipamento->image)
                                <div class="mb-4">
                                    <p class="text-sm text-gray-600 mb-2">Imagem atual:</p>
                                    <img src="{{ asset('uploads/' . $Equipamento->image) }}" alt="{{ $Equipamento->nome }}" class="max-h-40 rounded-lg shadow-md">
                                </div>
                            @endif

                            <div class="mt-1 flex items-center">
                                <input type="file" name="image" id="image" accept="image/*" class="block w-full text-sm text-gray-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-md file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-blue-50 file:text-blue-700
                                    hover:file:bg-blue-100">
                            </div>
                            <p class="mt-1 text-sm text-gray-500">PNG, JPG, GIF até 2MB (deixe em branco para não alterar)</p>
                            
                            <img id="preview" class="mt-4 max-h-64 rounded-lg shadow-md" style="display:none;" alt="Preview">
                        </div>

                        <div>
                            <div class="mb-2">
                                <label for="tipos_equipmento_id">Tipo de Equipamento:</label>
                            </div>
                            <select id="tipos_equipamento_id" name="tipos_equipamento_id" required class="w-full rounded-md bg-white py-1.5 pr-8 pl-3 text-base text-gray-900 outline-gray-300 focus:outline-indigo-500 sm:text-sm">
                                @foreach($tipos as $tipo)
                                    <option value="{{ $tipo->id }}" {{ $tipo->id == $Equipamento->tipos_equipamento_id ? 'selected' : '' }}>
                                        {{ $tipo->nome }}
                                    </option>
                                @endforeach
                            </select>                                
                        </div>

                        <div class="mt-6 mb-2">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Salvar Alterações
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <script>
        const fileInput = document.getElementById('image');
        const preview = document.getElementById('preview');

        fileInput.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</x-app-layout>