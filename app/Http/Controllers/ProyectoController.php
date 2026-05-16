<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use Illuminate\Http\Request;

class ProyectoController extends Controller
{
    
    /**
     * Listar los recursos.
     */
    public function index()
    {
        $proyectos = Proyecto::paginate(10);
        return view('proyectos.index', compact('proyectos'));
    }

    /**
     * mostrar formulario para crear un nuevo recurso.
     */
    public function create()
    {
        return view('proyectos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        request()->validate([
            'nombre_proyecto' => 'required|string',
            'presupuesto' => 'required|integer',
            'estado_proyecto' => 'required|string',
        ]);
        Proyecto::create($request->all());
        return redirect()->route('proyectos.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Proyecto $proyecto)
    {
        return view('proyectos.show', compact('proyecto'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Proyecto $proyecto)
    {
        return view('proyectos.edit', compact('proyecto'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Proyecto $proyecto)
    {
        request()->validate([
            'nombre_proyecto' => 'required|string',
            'presupuesto' => 'required|integer',
            'estado_proyecto' => 'required|string',
        ]);
        $proyecto->update($request->all());
        return redirect()->route('proyectos.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Proyecto $proyecto)
    {
        $proyecto->delete();
        return redirect()->route('proyectos.index');
    }

    /**
     * Remove the specified resource from storage.
     */
}