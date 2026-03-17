@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-lg-12 margin-tb d-flex justify-content-between align-items-center">
        <div>
            <h2>Editar Producto</h2>
        </div>
        <div>
            <a class="btn btn-primary btn-sm mb-2" href="{{ route('products.index') }}">
                <i class="fa fa-arrow-left"></i> Volver
            </a>
        </div>
    </div>
</div>

@if ($errors->any())
<div class="alert alert-danger">
    <strong>Error!</strong> Se encontraron problemas.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('products.update',$product->id, $product->codigo) }}" method="POST">
@csrf
@method('PUT')

<div class="row">

<div class="col-md-12 mb-3">
    <label class="form-label"><strong>Código</strong></label>
    <input 
        type="text"
        name="codigo"
        value="{{ old('codigo', $product->codigo) }}"
        class="form-control"
        placeholder="Código del producto">
</div>

<div class="col-md-12 mb-3">
    <label class="form-label"><strong>Nombre del Producto</strong></label>
    <input
        type="text"
        name="name"
        value="{{ old('name', $product->name) }}"
        class="form-control"
        placeholder="Nombre del producto">
</div>

<div class="col-md-12 mb-3">
    <label class="form-label"><strong>Precio</strong></label>
    <input
        type="number"
        step="0.01"
        name="price"
        value="{{ old('price', $product->price) }}"
        class="form-control"
        placeholder="Precio del producto">
</div>

<div class="col-12 text-center">
    <button type="submit" class="btn btn-primary btn-sm mt-2">
        <i class="fa-solid fa-floppy-disk"></i> Actualizar Producto
    </button>
</div>

</div>
</form>

@endsection