<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Criar Equipamento') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-[98%] mx-auto px-2 sm:px-4">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-12 text-gray-900">
                    
                    <form method="POST" action="{{ route('Equipamentos.store') }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        <div>
                            <div class="mb-2">
                                <label for="nome" class="block text-sm font-medium text-gray-700">Nome:</label>
                            </div>
                            <input type="text" name="nome" id="nome" required class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        </div>

                        <div>
                            <div class="mb-2">
                                <label for="fabricante" class="block text-sm font-medium text-gray-700">Fabricante:</label>
                            </div>
                            <input type="text" name="fabricante" id="fabricante" required class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <div class="mb-2">
                                    <label for="processador" class="block text-sm font-medium text-gray-700">Processador:</label>
                                </div>
                                <input type="text" name="processador" id="processador" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            </div>
                            <div>
                                <div class="mb-2">
                                    <label for="memoria_ram" class="block text-sm font-medium text-gray-700">Memória RAM:</label>
                                </div>
                                <input type="text" name="memoria_ram" id="memoria_ram" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            </div>
                        </div>

                        <div>
                            <div class="mb-2">
                                <label for="armazenamento" class="block text-sm font-medium text-gray-700">Armazenamento:</label>
                            </div>
                            <input type="text" name="armazenamento" id="armazenamento" required class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        </div>

                        <div>
                            <div class="mb-2">
                                <label for="cor" class="block text-sm font-medium text-gray-700">Cor:</label>
                            </div>
                            <input type="text" name="cor" id="cor" required class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        </div>

                        <div>
                            <div class="mb-2">
                                <label for="quantidade_estoque" class="block text-sm font-medium text-gray-700">Quantidade em Estoque:</label>
                            </div>
                            <input type="number" name="quantidade_estoque" id="quantidade_estoque" min="0" required class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        </div>

                        <div>
                            <div class="mb-2">
                                <label for="estoque_minimo_alerta" class="block text-sm font-medium text-gray-700">Estoque Mínimo:</label>
                            </div>
                            <input type="number" name="estoque_minimo_alerta" id="estoque_minimo_alerta" min="0" required class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        </div>

                        <div>
                            <div class="mb-2">
                                <label for="image" class="block text-sm font-medium text-gray-700">Imagem do Equipamento:</label>
                            </div>
                            <div class="mt-1 flex items-center">
                                <input type="file" name="image" id="image" accept="image/*" class="block w-full text-sm text-gray-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-md file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-blue-50 file:text-blue-700
                                    hover:file:bg-blue-100">
                            </div>
                            <p class="mt-1 text-sm text-gray-500">PNG, JPG, GIF até 2MB</p>
                           
                            <img id="preview" class="mt-4 max-h-64 rounded-lg shadow-sm mx-auto" style="display:none;" alt="Preview">
                        </div>

                        <div>
                            <div class="mb-2">
                                <label for="tipos_equipamentos_id" class="block text-sm font-medium text-gray-700">Tipo de Equipamento:</label>
                            </div>
                            <select id="tipos_equipamentos_id" name="tipos_equipamentos_id" required class="w-full rounded-md bg-white py-1.5 pr-8 pl-3 text-base text-gray-900 outline-gray-300 focus:outline-indigo-500 sm:text-sm">
                                <option value="">Selecione um tipo</option>
                                @foreach($tipos as $tipo)
                                    <option value="{{$tipo->id}}">{{$tipo->nome}}</option>
                                @endforeach
                            </select>                                     
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Salvar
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