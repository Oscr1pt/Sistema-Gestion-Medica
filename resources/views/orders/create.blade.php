@extends('layouts.app')
@section('content')
    <div class="container">
        <h2>Crear Nuevo Pedido</h2>
        <div class="pull-right">
            <a class="btn btn-primary btn-sm" href="{{ route('orders.index') }}"><i class="fa fa-arrow-left"></i> volver</a>
        </div>
        <form action="{{ route('orders.store') }}" method="POST">
            @csrf
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Se encontraron errores:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="form-group">
                <strong>Seleccionar Cliente:</strong>
                <select name="client_id" class="form-control">
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}">
                            {{ $client->nombre_cliente }} - ({{ $client->cedula }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <strong>Seleccionar Producto:</strong>
                <select name="product_id" class="form-control">
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">
                            {{ $product->codigo }} - {{ $product->name }} - {{ $product->price }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <strong>Descripción del Producto:</strong>
                <input type="text" name="descripcion" class="form-control" placeholder="Ej: Laptop Dell">
            </div>
            <div class="form-group">
                <strong>Monto:</strong>
                <input type="number" step="0.01" name="monto" class="form-control" placeholder="100">
            </div>
            <div class="form-group">
                <strong>Cantidad:</strong>
                <input type="number" name="cantidad" class="form-control" placeholder="1" min="1">
            </div>
            <div class="col-12 text-center mt-3">
                <button type="submit" class="btn btn-success btn-sm">
                    <i class="fa-solid fa-floppy-disk"></i> Guardar Producto
                </button>
            </div>
        </form>
    </div>
@endsection