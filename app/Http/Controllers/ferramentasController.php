<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Ferramenta;
use Illuminate\Http\Request;

class ferramentasController extends Controller
{
public function index(Request $request)
{
    $categorias = Categoria::all();

    $ferramentas = Ferramenta::with('categoria')
        ->when($request->categoria, function ($query, $categoriaId) {
            $query->where('categoria_id', $categoriaId);
        })
        ->get();

    return view('ferramentas.index', compact('ferramentas', 'categorias'));
}
    public function create()
    {
        $categorias = Categoria::all();

        return view('ferramentas.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $dados = $request->only([
            'nome',
            'material',
            'tensao',
            'setor',
            'quantidade',
            'categoria_id'
        ]);

        if ($request->hasFile('image')) {
            $dados['image'] = $request->file('image')->store('ferramentas', 'public');
        }

        Ferramenta::create($dados);

        return redirect()->route('ferramentas.index');
    }

    public function show(Ferramenta $ferramenta)
    {
        //
    }

    public function edit(Ferramenta $ferramenta)
    {
        $categorias = Categoria::all();

        return view('ferramentas.edit', compact('ferramenta', 'categorias'));
    }

    public function update(Request $request, Ferramenta $ferramenta)
    {
        $dados = $request->only([
            'nome',
            'material',
            'tensao',
            'setor',
            'quantidade',
            'categoria_id'
        ]);

        if ($request->hasFile('image')) {
            $dados['image'] = $request->file('image')->store('ferramentas', 'public');
        }

        $ferramenta->update($dados);

        return redirect()->route('ferramentas.index');
    }

    public function destroy(Ferramenta $ferramenta)
    {
        $ferramenta->delete();

        return redirect()->route('ferramentas.index');
    }
}