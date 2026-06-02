<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ferramentas') }}
        </h2>
    </x-slot>

    @php
        $alertaEstoque = $ferramentas->where('quantidade', '<', 5)->count();
        $categoriaAtiva = request('categoria');
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if($alertaEstoque > 0)
                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                    ⚠ Existem {{ $alertaEstoque }} ferramenta(s) com estoque baixo!
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <button class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 mb-6">
                        <a href="{{ route('ferramentas.create') }}">
                            😍 Adicione uma nova ferramenta
                        </a>
                    </button>

                    {{-- ABAS DE CATEGORIA --}}
                    <div class="mb-4 flex gap-2 flex-wrap">

                        <a href="{{ route('ferramentas.index') }}"
                           class="px-4 py-2 rounded 
                           {{ !$categoriaAtiva ? 'bg-gray-900' : 'bg-gray-800' }} text-white">
                            Todas
                        </a>

                        @foreach($categorias as $categoria)
                            <a href="{{ route('ferramentas.index', ['categoria' => $categoria->id]) }}"
                               class="px-4 py-2 rounded 
                               {{ $categoriaAtiva == $categoria->id ? 'bg-blue-800' : 'bg-blue-600' }} text-white">
                                {{ $categoria->name }}
                            </a>
                        @endforeach

                    </div>

                    {{-- TABELA --}}
                    <table class="min-w-full border-collapse border border-gray-300">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border border-gray-300 px-6 py-3 text-left font-semibold">Imagem</th>
                                <th class="border border-gray-300 px-6 py-3 text-left font-semibold">Nome</th>
                                <th class="border border-gray-300 px-6 py-3 text-left font-semibold">Material</th>
                                <th class="border border-gray-300 px-6 py-3 text-left font-semibold">Tensão</th>
                                <th class="border border-gray-300 px-6 py-3 text-left font-semibold">Setor</th>
                                <th class="border border-gray-300 px-6 py-3 text-left font-semibold">Quantidade</th>
                                <th class="border border-gray-300 px-6 py-3 text-left font-semibold">Categoria</th>
                                <th class="border border-gray-300 px-6 py-3 text-left font-semibold">Editar</th>
                                <th class="border border-gray-300 px-6 py-3 text-left font-semibold">Deletar</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($ferramentas as $ferramenta)
                                <tr class="hover:bg-gray-50 {{ $ferramenta->quantidade < 5 ? 'bg-red-100' : '' }}">

                                    <td class="border border-gray-300 px-6 py-3">
                                        @if($ferramenta->image)
                                            <img src="{{ asset('storage/' . $ferramenta->image) }}"
                                                alt="{{ $ferramenta->nome }}"
                                                class="w-16 h-16 object-cover rounded-lg">
                                        @else
                                            Sem imagem
                                        @endif
                                    </td>

                                    <td class="border border-gray-300 px-6 py-3">
                                        {{ $ferramenta->nome }}
                                    </td>

                                    <td class="border border-gray-300 px-6 py-3">
                                        {{ $ferramenta->material }}
                                    </td>

                                    <td class="border border-gray-300 px-6 py-3">
                                        {{ $ferramenta->tensao }}
                                    </td>

                                    <td class="border border-gray-300 px-6 py-3">
                                        {{ $ferramenta->setor }}
                                    </td>

                                    <td class="border border-gray-300 px-6 py-3">
                                        {{ $ferramenta->quantidade }}

                                        @if($ferramenta->quantidade < 5)
                                            <span class="ml-2 px-2 py-1 text-xs bg-red-600 text-white rounded">
                                                Baixo estoque
                                            </span>
                                        @endif
                                    </td>

                                    <td class="border border-gray-300 px-6 py-3">
                                        {{ $ferramenta->categoria->name ?? 'Sem categoria' }}
                                    </td>

                                    <td class="border border-gray-300 px-6 py-3">
                                        <a href="{{ route('ferramentas.edit', $ferramenta) }}"
                                            class="text-green-600 hover:text-green-900 hover:underline">
                                            Editar
                                        </a>
                                    </td>

                                    <td class="border border-gray-300 px-6 py-3">
                                        <form method="POST"
                                            action="{{ route('ferramentas.destroy', $ferramenta) }}"
                                            style="display:inline;">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                onclick="return confirm('Tem certeza?')"
                                                class="text-red-600 hover:text-red-900">
                                                Deletar
                                            </button>
                                        </form>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-6 text-gray-500">
                                        Nenhuma ferramenta encontrada
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>