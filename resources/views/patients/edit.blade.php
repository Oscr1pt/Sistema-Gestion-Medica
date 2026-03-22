@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-lg-12 margin-tb d-flex justify-content-between align-items-center">
        <div>
            <h2>Editar Paciente</h2>
        </div>
        <div>
            <a class="btn btn-primary btn-sm mb-2" href="{{ route('patients.index') }}">
                <i class="fa fa-arrow-left"></i> Volver
            </a>
        </div>
    </div>
</div>

@if ($errors->any())
<div class="alert alert-danger">
    <strong>¡Error!</strong> Se encontraron problemas.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('patients.update',$patient->id) }}" method="POST">
@csrf
@method('PUT')

<div class="row">

<div class="col-md-12 mb-3">
    <label class="form-label"><strong>Cédula</strong></label>
    <input 
        type="text"
        name="cedula"
        value="{{ old('cedula', $patient->cedula) }}"
        class="form-control"
        placeholder="Cédula">
</div>

<div class="col-md-12 mb-3">
    <label class="form-label"><strong>Nombre del Paciente</strong></label>
    <input
        type="text"
        name="nombre_paciente"
        value="{{ old('nombre_paciente', $patient->nombre_paciente) }}"
        class="form-control"
        placeholder="Nombre del paciente">
</div>

<div class="col-md-12 mb-3">
    <label class="form-label"><strong>Teléfono</strong></label>
    <input
        type="text"
        name="telefono"
        value="{{ old('telefono', $patient->telefono) }}"
        class="form-control"
        placeholder="Teléfono del paciente">
</div>

<div class="col-md-12 mb-3">
    <label class="form-label"><strong>Dirección</strong></label>
    <input
        type="text"
        name="direccion"
        value="{{ old('direccion', $patient->direccion) }}"
        class="form-control"
        placeholder="Dirección del paciente">
</div>

<div class="col-md-12 mb-3">
    <label class="form-label"><strong>Email</strong></label>
    <input
        type="email"
        name="email"
        value="{{ old('email', $patient->email) }}"
        class="form-control"
        placeholder="Email del paciente">
</div>

<div class="col-12 text-center">
    <button type="submit" class="btn btn-primary btn-sm mt-2">
        <i class="fa-solid fa-floppy-disk"></i> Actualizar Paciente
    </button>
</div>

</div>
</form>


@endsection