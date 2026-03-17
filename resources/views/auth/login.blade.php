@extends('layouts.app')

@section('content')

<style>

body{
background: linear-gradient(135deg,#0d6efd,#4facfe);
height:100vh;
}

.login-card{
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

<div class="card login-card border-0">

<div class="card-body p-5">

<div class="text-center mb-4">

<i class="fa-solid fa-user-doctor fa-3x text-primary mb-3"></i>

<h3 class="system-title">
Sistema de Citas Médicas
</h3>

<p class="text-muted">
Panel de acceso
</p>

</div>

<form method="POST" action="{{ route('login') }}">
@csrf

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
autofocus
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
autocomplete="current-password"
>

@error('password')
<span class="invalid-feedback">
<strong>{{ $message }}</strong>
</span>
@enderror

</div>


<div class="mb-3 form-check">

<input
class="form-check-input"
type="checkbox"
name="remember"
id="remember"
{{ old('remember') ? 'checked' : '' }}
>

<label class="form-check-label">
Recordarme
</label>

</div>


<div class="d-grid">

<button type="submit" class="btn btn-primary btn-lg">

<i class="fa-solid fa-right-to-bracket"></i>
 Iniciar Sesión

</button>

</div>


@if (Route::has('password.request'))

<div class="text-center mt-3">

<a class="text-decoration-none" href="{{ route('password.request') }}">
¿Olvidaste tu contraseña?
</a>

</div>

@endif

</form>

</div>

</div>

</div>

</div>

@endsection