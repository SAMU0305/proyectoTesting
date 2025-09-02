<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */




    // funcion para verificar si el RUT ya existe
     public function checkRut($rut)
{
    $existe = Usuario::where('rut', $rut)->exists();
    return response()->json(['exists' => $existe]);
}


public function buscar(Request $request)
{
    $paciente = null;

    if ($request->has('apellidos') && $request->apellidos != '') {
        $paciente = \App\Models\Usuario::where('apellidos', $request->apellidos)->first();

        if (!$paciente) {
            // Guardar mensaje de error en la sesión
            return redirect()->route('usuario.buscar')
                             ->with('error', 'No se encontró ningún paciente con esos apellidos.')
                             ->withInput();
        }
    }

    return view('busqueda', compact('paciente'));
}



    
public function store(Request $request)
    {
        $request->validate([
        'rut' => 'required|string|max:15',
        'nombres' => 'required|string|max:100',
        'apellidos' => 'required|string|max:255',
        'fecha_nacimiento' => 'required|date',
        'direccion' => 'required|string|max:255',
        'ciudad' => 'required|string|max:255',
        'telefono' => 'nullable|string|max:15',
        'email' => 'required|email|max:255',
        'estado_civil' => 'nullable|string|max:255',
        'comentarios' => 'nullable|string'
    ]);

    Usuario::updateOrCreate(
        ['rut' => $request->rut],
        $request->only([
            'nombres',
            'apellidos',
            'fecha_nacimiento',
            'direccion',
            'ciudad',
            'telefono',
            'email',
            'estado_civil',
            'comentarios'
        ])
    );

    return redirect()->route('registro')->with('success', 'Paciente registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Usuario $usuario)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Usuario $usuario)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Usuario $usuario)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Usuario $usuario)
    {
        //
    }

    
}
