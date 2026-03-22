<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<meta name="csrf-token" content="{{ csrf_token() }}">

<title>{{ config('app.name', 'Laravel') }}</title>

<link rel="dns-prefetch" href="//fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

@vite(['resources/sass/app.scss', 'resources/js/app.js'])

<style>
.nav-link:hover{
background:#0d6efd;
border-radius:6px;
}
</style>

</head>

<body>

<div id="app">

{{-- NAVBAR PARA USUARIOS NO LOGUEADOS --}}
@guest

<nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
<div class="{{ request()->routeIs('login') ? 'container-fluid px-0' : 'container' }}">

<a class="navbar-brand" href="{{ route('login') }}">
<i class="fa-solid fa-hospital"></i> Sistema Médico
</a>

<ul class="navbar-nav ms-auto">

@if (Route::has('login'))
<li class="nav-item">
<a class="nav-link" href="{{ route('login') }}">
<i class="fa fa-sign-in-alt"></i> Login
</a>
</li>
@endif

@if (Route::has('register'))
<li class="nav-item">
<a class="nav-link" href="{{ route('register') }}">
<i class="fa fa-user-plus"></i> Register
</a>
</li>
@endif

</ul>

</div>
</nav>

@if(request()->routeIs('login'))
    @yield('content')
@else
    <div class="container mt-4">
        @yield('content')
    </div>
@endif

@endguest


{{-- PANEL CON SIDEBAR PARA USUARIOS LOGUEADOS --}}
@auth

<div class="d-flex">

<!-- SIDEBAR -->
<div class="bg-dark text-white p-3 vh-100" style="width:260px;">

<h4 class="text-center">
<a class="text-decoration-none text-white" href="{{ route('home') }}">
<i class="fa-solid fa-hospital"></i> Gestión Médica
</a>
</h4>

<hr>

<ul class="nav flex-column">

<li class="nav-item mb-2">
<a class="nav-link text-white" href="{{ route('home') }}">
<i class="fa fa-chart-line"></i> Dashboard
</a>
</li>

<li class="nav-item mb-2">
<a class="nav-link text-white" href="{{ route('patients.index') }}">
<i class="fa fa-user-injured"></i> Pacientes
</a>
</li>

<li class="nav-item mb-2">
<a class="nav-link text-white" href="{{ route('products.index') }}">
<i class="fa fa-pills"></i> Productos
</a>
</li>

<li class="nav-item mb-2">
<a class="nav-link text-white" href="{{ route('orders.index') }}">
<i class="fa fa-calendar-check"></i> Citas
</a>
</li>

<li class="nav-item mb-2">
<a class="nav-link text-white" href="{{ route('users.index') }}">
<i class="fa fa-users"></i> Usuarios
</a>
</li>

<li class="nav-item mb-2">
<a class="nav-link text-white" href="{{ route('roles.index') }}">
<i class="fa fa-user-shield"></i> Roles
</a>
</li>

<hr>

<li class="nav-item">
<a class="nav-link text-danger"
href="{{ route('logout') }}"
onclick="event.preventDefault(); document.getElementById('logout-form').submit();">

<i class="fa fa-sign-out-alt"></i> Logout
</a>

<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
@csrf
</form>

</li>

</ul>

</div>


<!-- CONTENIDO -->
<div class="flex-grow-1 p-4 bg-light">

@yield('content')

</div>

</div>

@endauth

</div>



</body>
</html>