@extends('layouts.app')

@section('content')

<style>

body{
background: linear-gradient(135deg,#0d6efd,#4facfe);
height:100vh;
}

.register-card{
border-radius:15px;
box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

.system-title{
font-weight:700;
color:#0d6efd;
}

</style>

<div class="container vh-100 d-flex align-items-center justify-content-center">

<div class="col-md-5">

<div class="card register-card border-0">

<div class="card-body p-5">

<div class="text-center mb-4">

<i class="fa-solid fa-user-plus fa-3x text-primary mb-3"></i>

<h3 class="system-title">
Registro de Usuario
</h3>

<p class="text-muted">
Sistema de Citas Médicas
</p>

</div>

<form method="POST" action="{{ route('register') }}">
@csrf

<div class="mb-3">

<label class="form-label">Nombre</label>

<input
id="name"
type="text"
class="form-control @error('name') is-invalid @enderror"
name="name"
value="{{ old('name') }}"
required
autocomplete="name"
autofocus
>

@error('name')
<span class="invalid-feedback">
<strong>{{ $message }}</strong>
</span>
@enderror

</div>

<div class="mb-3">

<label class="form-label">Correo electrónico</label>

<input
id="email"
type="email"
class="form-control @error('email') is-invalid @enderror"
name="email"
value="{{ old('email') }}"
required
autocomplete="email"
>

@error('email')
<span class="invalid-feedback">
<strong>{{ $message }}</strong>
</span>
@enderror

</div>

<div class="mb-3">

<label class="form-label">Contraseña</label>

<input
id="password"
type="password"
class="form-control @error('password') is-invalid @enderror"
name="password"
required
autocomplete="new-password"
>

@error('password')
<span class="invalid-feedback">
<strong>{{ $message }}</strong>
</span>
@enderror

</div>

<div class="mb-3">

<label class="form-label">Confirmar contraseña</label>

<input
id="password-confirm"
type="password"
class="form-control"
name="password_confirmation"
required
autocomplete="new-password"
>

</div>

<div class="d-grid">

<button type="submit" class="btn btn-primary btn-lg">

<i class="fa-solid fa-user-plus"></i>
 Crear Cuenta

</button>

</div>

</form>

</div>

</div>

</div>

</div>

@endsection
