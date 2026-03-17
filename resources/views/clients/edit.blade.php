@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-lg-12 margin-tb d-flex justify-content-between align-items-center">
        <div>
            <h2>Editar Cliente</h2>
        </div>
        <div>
            <a class="btn btn-primary btn-sm mb-2" href="{{ route('clients.index') }}">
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

<form action="{{ route('clients.update',$client->id) }}" method="POST">
@csrf
@method('PUT')

<div class="row">

<div class="col-md-12 mb-3">
    <label class="form-label"><strong>Cédula</strong></label>
    <input 
        type="text"
        name="cedula"
        value="{{ old('cedula', $client->cedula) }}"
        class="form-control"
        placeholder="Cédula">
</div>

<div class="col-md-12 mb-3">
    <label class="form-label"><strong>Nombre del Cliente</strong></label>
    <input
        type="text"
        name="nombre_cliente"
        value="{{ old('nombre_cliente', $client->nombre_cliente) }}"
        class="form-control"
        placeholder="Nombre del cliente">
</div>

<div class="col-12 text-center">
    <button type="submit" class="btn btn-primary btn-sm mt-2">
        <i class="fa-solid fa-floppy-disk"></i> Actualizar Cliente
    </button>
</div>

</div>
</form>


@endsection