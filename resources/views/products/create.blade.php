@extends('layouts.app')

@section('content')

<div class="row mb-3">
    <div class="col-lg-12 d-flex justify-content-between align-items-center">
        <h2>Agregar Nuevo Producto</h2>

        <a class="btn btn-primary btn-sm" href="{{ route('products.index') }}">
            <i class="fa fa-arrow-left"></i> Volver
        </a>
    </div>
</div>

@if ($errors->any())
<div class="alert alert-danger">
    <strong>¡Error!</strong> Se presentaron problemas al crear el producto.

    <ul class="mt-2 mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('products.store') }}" method="POST">
@csrf

<div class="card">
<div class="card-body">

<div class="row">

<div class="col-md-6 mb-3">
<label class="form-label"><strong>Código</strong></label>
<input 
type="text" 
name="codigo" 
class="form-control"
value="{{ old('codigo') }}"
placeholder="Código del producto">
</div>

<div class="col-md-6 mb-3">
<label class="form-label"><strong>Nombre del Producto</strong></label>
<input 
type="text" 
name="name" 
class="form-control"
value="{{ old('name') }}"
placeholder="Nombre del producto">
</div>

<div class="col-md-6 mb-3">
<label class="form-label"><strong>Precio</strong></label>
<input 
type="text" 
name="price" 
class="form-control"
value="{{ old('price') }}"
placeholder="Precio del producto">
</div>

<div class="col-12 text-center mt-3">
<button type="submit" class="btn btn-success btn-sm">
<i class="fa-solid fa-floppy-disk"></i> Guardar Producto
</button>
</div>

</div>

</div>
</div>

</form>

@endsection