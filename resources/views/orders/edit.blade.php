@extends('layouts.app')

@section('content')

<div class="container">
<h2>Editar Orden</h2>

@if ($errors->any())
<div class="alert alert-danger">
<strong>Error!</strong>
<ul>
@foreach ($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif

<form action="{{ route('orders.update', $order->id) }}" method="POST">
@csrf
@method('PUT')

<div class="form-group mb-3">
<strong>Cliente:</strong>
<select name="client_id" class="form-control">
@foreach($clients as $client)
<option value="{{ $client->id }}" 
{{ $order->client_id == $client->id ? 'selected' : '' }}>
{{ $client->nombre_cliente }} ({{ $client->cedula }})
</option>
@endforeach
</select>
</div>

<div class="form-group mb-3">
<strong>Producto:</strong>
<select name="product_id" class="form-control">
@foreach($products as $product)
<option value="{{ $product->id }}" 
{{ $order->product_id == $product->id ? 'selected' : '' }}>
{{ $product->codigo }} - {{ $product->name }}
</option>
@endforeach
</select>
</div>

<div class="form-group mb-3">
<strong>Descripción:</strong>
<input type="text" 
name="descripcion" 
class="form-control"
value="{{ old('descripcion', $order->descripcion) }}">
</div>

<div class="form-group mb-3">
<strong>Monto:</strong>
<input type="number" 
step="0.01"
name="monto" 
class="form-control"
value="{{ old('monto', $order->monto) }}">
</div>

<div class="form-group mb-3">
<strong>Cantidad:</strong>
<input type="number" 
name="cantidad" 
class="form-control"
value="{{ old('cantidad', $order->cantidad) }}">
</div>

<button type="submit" class="btn btn-primary mt-2">
<i class="fa-solid fa-floppy-disk"></i> Actualizar Orden
</button>

</form>
</div>

@endsection