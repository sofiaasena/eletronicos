<?php

namespace App\Http\Controllers;

use App\Models\TipoEquipamento;
use Illuminate\Http\Request;

class TipoEquipamentoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tipoEquipamentos = TipoEquipamento::all();
        return view('TipoEquipamentos.index', compact('tipoEquipamentos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('TipoEquipamentos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        TipoEquipamento::create([
            'name' => $request->input('name'),
        ]);

        return redirect()->route('TipoEquipamentos.index')
                         ->with('success', 'Tipo de equipamento criado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(TipoEquipamento $TipoEquipamento)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $tipoEquipamento = TipoEquipamento::findOrFail($id);
        return view('TipoEquipamentos.edit', compact('tipoEquipamento'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TipoEquipamento $TipoEquipamento)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $TipoEquipamento->update([
            'name' => $request->name
        ]);

        return redirect()->route('TipoEquipamentos.index')
                         ->with('success', 'Tipo de equipamento atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TipoEquipamento $TipoEquipamento)
    {
        $TipoEquipamento->delete();

        return redirect()->route('TipoEquipamentos.index')
                         ->with('success', 'Tipo de equipamento excluído com sucesso!');
    }
}