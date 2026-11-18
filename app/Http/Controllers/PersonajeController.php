<?php

namespace App\Http\Controllers;

use App\Enums\Genero;
use App\Http\Requests\PersonajeRequest;
use App\Models\Personaje;
use Inertia\Inertia;

class PersonajeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $personajes = Personaje::latest()->paginate(10);

        return Inertia::render('Personajes/Index', [
            'personajes' => $personajes,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Personajes/Create', [
            'generos' => Genero::cases(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PersonajeRequest $request)
    {
        Personaje::create($request->validated());

        return redirect()->route('personajes.index')->with('success', 'Personaje creado exitosamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Personaje $personaje)
    {
        return Inertia::render('Personajes/Edit', [
            'personaje' => $personaje,
            'generos' => Genero::cases(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PersonajeRequest $request, Personaje $personaje)
    {
        $personaje->update($request->validated());

        return redirect()->route('personajes.index')->with('success', 'Personaje actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Personaje $personaje)
    {
        $personaje->delete();

        return redirect()->back()->with('success', 'Personaje eliminado exitosamente.');
    }
}
