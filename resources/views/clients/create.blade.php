@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-lg-12 margin-tb">
        <div class="pull-left">
            <h2>Agregar Nuevo Cliente</h2>
        </div>
        <div class="pull-right">
            <a class="btn btn-primary btn-sm" href="{{ route('clients.index') }}"><i class="fa fa-arrow-left"></i> volver</a>
        </div>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Whoops!</strong> Se presentó un error al crear el cliente.<br><br>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('clients.store') }}" method="POST">
    @csrf

<div class="col-md-6 mb-3">
<label class="form-label"><strong>Cedula</strong></label>
<input 
type="text" 
name="cedula" 
class="form-control"
value="{{ old('cedula') }}"
placeholder="Cedula del cliente">
</div>

<div class="col-md-6 mb-3">
<label class="form-label"><strong>Nombre del Cliente</strong></label>
<input 
type="text" 
name="nombre_cliente" 
class="form-control"
value="{{ old('nombre_cliente') }}"
placeholder="Nombre del cliente">
</div>

<div class="col-12 text-center mt-3"></div>
<button type="submit" class="btn btn-success btn-sm"><i class="fa-solid fa-floppy-disk"></i> Guardar Cliente</button>
@endsection
