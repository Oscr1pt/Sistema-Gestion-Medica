<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PatientController extends Controller
{


    function __construct()
    {
        $this->middleware('permission:user-list|user-create|user-edit|user-delete', ['only' => ['index', 'store']]);
        $this->middleware('permission:user-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:user-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:user-delete', ['only' => ['destroy']]);
    }

    public function index()
    {
        $patients = Patient::latest()->paginate(5);

        return view('patients.index', compact('patients'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre_paciente' => 'required',
            'cedula' => 'required|numeric',
            'telefono' => 'nullable',
            'direccion' => 'nullable',
            'email' => 'nullable|email'
        ]);

        Patient::create($data);

        return redirect()->route('patients.index')->with('success', 'Paciente creado con éxito.');
    }

        public function show($id): View
    {
        $patient = Patient::find($id);

        return view('patients.show',compact('patient'));
    }

    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $data = $request->validate([
            'cedula' => 'required',
            'nombre_paciente' => 'required',    
            'telefono' => 'nullable',
            'direccion' => 'nullable',
            'email' => 'nullable|email'
        ]);

        $patient->update($data);

        return redirect()->route('patients.index')->with('success', 'Paciente actualizado correctamente.');
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();
        return redirect()->route('patients.index')->with('success', 'Paciente eliminado correctamente.');
    }
}
