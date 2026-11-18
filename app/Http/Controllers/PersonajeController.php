<?php

namespace App\Http\Controllers;

use App\Enums\Genero;
use App\Exceptions\SwapiException;
use App\Http\Requests\PersonajeRequest;
use App\Models\Personaje;
use App\Services\SwapiService;
use Illuminate\Http\Request;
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

    public function importar(Request $request, SwapiService $swapiService)
    {
        $validado = $request->validate(
            ['swapi_id' => ['required', 'integer', 'between:1,83', 'unique:personajes,swapi_id']],
            [
                'swapi_id.required' => 'El ID de SWAPI es requerido.',
                'swapi_id.integer' => 'El ID de SWAPI debe ser un número entero.',
                'swapi_id.between' => 'El ID de SWAPI debe estar entre 1 y 83.',
                'swapi_id.unique' => 'El ID de SWAPI ya ha sido importado previamente.',
            ],
        );

        try {
            $datosPersonaje = $swapiService->obtenerPersonaje($validado['swapi_id']);
        } catch (SwapiException $e) {
            return redirect()->back()->withErrors(['swapi_id' => $e->getMessage()]);
        }

        Personaje::create($datosPersonaje);

        return redirect()->route('personajes.index')->with('success', "{$datosPersonaje['nombre']} importado exitosamente.");
    }
}
