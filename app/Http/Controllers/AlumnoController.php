<?php

namespace App\Http\Controllers;
use App\Models\Alumno;
use Illuminate\Http\Request;

class AlumnoController extends Controller
{
    public function index()
    {
        $alumnos = Alumno::all();
        return view('alumnos', compact('alumnos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'edad' => 'required|integer|min:1',
        ]);

        Alumno::create([
            'nombre' => $request->nombre,
            'edad' => $request->edad,
        ]);

        return redirect()->back();
    }
}
