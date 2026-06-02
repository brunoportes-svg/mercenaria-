<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Ferramenta') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form method="POST" action="{{ route('ferramentas.update', $ferramenta) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div>
                            <div class="mt-2 mb-2">
                                <label for="nome">Nome:</label>
                            </div>
                            <input type="text" name="nome" id="nome"
                                value="{{ $ferramenta->nome }}"
                                class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        </div>

                        <div>
                            <div class="mt-2 mb-2">
                                <label for="material">Material:</label>
                            </div>
                            <input type="text" name="material" id="material"
                                value="{{ $ferramenta->material }}"
                                class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        </div>

                        <div>
                            <div class="mt-2 mb-2">
                                <label for="tensao">Tensão:</label>
                            </div>
                            <input type="text" name="tensao" id="tensao"
                                value="{{ $ferramenta->tensao }}"
                                class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        </div>

                        <div>
                            <div class="mt-2 mb-2">
                                <label for="setor">Setor:</label>
                            </div>
                            <input type="text" name="setor" id="setor"
                                value="{{ $ferramenta->setor }}"
                                class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        </div>

                        <div>
                            <div class="mt-2 mb-2">
                                <label for="quantidade">Quantidade:</label>
                            </div>
                            <input type="number" name="quantidade" id="quantidade"
                                value="{{ $ferramenta->quantidade }}"
                                class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        </div>

                        {{-- Imagem --}}
                        <div>
                            <div class="mt-2 mb-2">
                                <label for="image">Imagem da Ferramenta:</label>
                            </div>

                            @if($ferramenta->image)
                                <div class="mb-4">
                                    <p class="text-sm text-gray-600 mb-2">Imagem atual:</p>
                                    <img src="{{ asset('storage/' . $ferramenta->image) }}"
                                        class="max-h-40 rounded-lg">
                                </div>
                            @endif

                            <div class="mt-1 flex items-center">
                                <input type="file"
                                    name="image"
                                    id="image"
                                    accept="image/*"
                                    class="block w-full text-sm text-gray-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-md file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-blue-50 file:text-blue-700
                                    hover:file:bg-blue-100">
                            </div>

                            <p class="mt-1 text-sm text-gray-500">
                                PNG, JPG, GIF até 2MB
                            </p>

                            <img id="preview"
                                class="mt-4 max-h-64 rounded-lg"
                                style="display:none;"
                                alt="Preview">
                        </div>

                        <div>
                            <div class="mb-2 mt-2">
                                <label for="categoria_id">Categoria:</label>
                            </div>

                            <select id="categoria_id"
                                name="categoria_id"
                                class="w-full rounded-md bg-white py-1.5 pr-8 pl-3 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">

                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}"
                                        @selected($categoria->id == $ferramenta->categoria_id)>
                                        {{ $categoria->name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="mt-4">
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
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