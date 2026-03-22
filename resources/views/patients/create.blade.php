@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-lg-12 margin-tb">
        <div class="pull-left">
            <h2>Agregar Nuevo Paciente</h2>
        </div>
        <div class="pull-right">
            <a class="btn btn-primary btn-sm" href="{{ route('patients.index') }}"><i class="fa fa-arrow-left"></i> volver</a>
        </div>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Whoops!</strong> Se presentó un error al crear el paciente.<br><br>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('patients.store') }}" method="POST">
    @csrf

<div class="col-md-6 mb-3">
<label class="form-label"><strong>Cedula</strong></label>
<input 
type="text" 
name="cedula" 
class="form-control"
value="{{ old('cedula') }}"
placeholder="Cedula del paciente">
</div>

<div class="col-md-6 mb-3">
<label class="form-label"><strong>Nombre del Paciente</strong></label>
<input 
type="text" 
name="nombre_paciente" 
class="form-control"
value="{{ old('nombre_paciente') }}"
placeholder="Nombre del paciente">
</div>

<div class="col-md-6 mb-3">
<label class="form-label"><strong>Teléfono</strong></label>
<input 
type="text" 
name="telefono" 
class="form-control"
value="{{ old('telefono') }}"
placeholder="Telefono del paciente">
</div>

<div class="col-md-6 mb-3">
<label class="form-label"><strong>Direccion</strong></label>
<input 
type="text" 
name="direccion" 
class="form-control"
value="{{ old('direccion') }}"
placeholder="Direccion del paciente">
</div>

<div class="col-md-6 mb-3">
<label class="form-label"><strong>Email</strong></label>
<input 
type="email" 
name="email" 
class="form-control"
value="{{ old('email') }}"
placeholder="Email del paciente">
</div>

<div class="col-12 text-center mt-3"></div>
<button type="submit" class="btn btn-success btn-sm"><i class="fa-solid fa-floppy-disk"></i> Guardar Paciente</button>
@endsection
