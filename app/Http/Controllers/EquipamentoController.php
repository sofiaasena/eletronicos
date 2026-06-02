<?php

namespace App\Http\Controllers;

use App\Models\Equipamento;
use App\Models\TipoEquipamento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; 

class EquipamentoController extends Controller
{
    public function index()
    {
        $equipamentos = Equipamento::with('tipo')->get();
        return view('Equipamentos.index', compact('equipamentos'));
    }

    public function create()
    {
        $tipos = TipoEquipamento::all();
        return view('Equipamentos.create', compact('tipos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'fabricante' => 'required|string|max:255',
            'processador' => 'nullable|string',
            'memoria_ram' => 'nullable|string',
            'armazenamento' => 'nullable|string',
            'cor' => 'nullable|string',
            'quantidade_estoque' => 'required|integer|min:0',
            'estoque_minimo_alerta' => 'required|integer|min:0',
            'tipos_equipamentos_id' => 'required|exists:tipos_equipamentos,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', 
            'image.image' => 'O arquivo deve ser uma imagem válida.',
            'image.mimes' => 'A imagem deve ser do tipo: jpeg, png, jpg ou gif.',
            'image.max' => 'A imagem não pode ser maior que 2MB.',
        ]);

       
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('equipamentos', 'public');
            $validated['image'] = $imagePath;
        }

        Equipamento::create($validated);

        return redirect()->route('Equipamentos.index')->with('success', 'Equipamento criado com sucesso!');
    }

   public function edit(Equipamento $Equipamento) 
{
   
    $tipos = TipoEquipamento::all(); 
    
    return view('Equipamentos.edit', compact('Equipamento', 'tipos')); 
}

public function update(Request $request, Equipamento $equipamento)
{
    $validated = $request->validate([
    'nome' => 'required|string|max:255',
    'fabricante' => 'required|string|max:255',
    'processador' => 'nullable|string|max:255',
    'memoria_ram' => 'nullable|string|max:255',
    'armazenamento' => 'required|string|max:255',
    'cor' => 'required|string|max:255',
    'quantidade_estoque' => 'required|integer|min:0',
    'estoque_minimo_alerta' => 'required|integer|min:0',
    'tipos_equipamento_id' => 'required|exists:tipos_equipamentos,id', 
]);

    if ($request->hasFile('image')) {
        if ($equipamento->image && \Storage::disk('public')->exists($equipamento->image)) {
            \Storage::disk('public')->delete($equipamento->image);
        }

        $path = $request->file('image')->store('equipamentos', 'public');
        $validated['image'] = $path;
    }

    $equipamento->update($validated);

    return redirect()->route('Equipamentos.index')->with('success', 'Equipamento atualizado com sucesso!');
}

    public function destroy(Equipamento $Equipamento)
    {
        
        if ($Equipamento->image && Storage::disk('public')->exists($Equipamento->image)) {
            Storage::disk('public')->delete($Equipamento->image);
        }

        $Equipamento->delete();
        return redirect()->route('Equipamentos.index')->with('success', 'Equipamento excluído com sucesso!');
    }
}