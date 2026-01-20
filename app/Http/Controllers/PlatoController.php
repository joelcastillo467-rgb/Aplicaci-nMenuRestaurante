<?php

namespace App\Http\Controllers;

use App\Models\Plato;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlatoController extends Controller
{
    
    public function index()
    {
        $platos = Plato::all();
        return view('platos.index', compact('platos'));
    }

    
    public function create()
    {
        return view('platos.create');
    }

    
    public function store(Request $request)
    {
        
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'precio' => 'required|numeric',
            'categoria' => 'required|string|max:100',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        
        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('platos', 'public');
        }

        
        Plato::create($data);

        
        return redirect()->route('platos.index')->with('success', 'Plato creado correctamente');
    }
}