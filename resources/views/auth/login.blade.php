@extends('layouts.app')

@section('content')

<style>

body {
    margin: 0 !important;
    padding: 0 !important;
}

.navbar {
    margin: 0 !important;
}


.login-container {
    position: relative;
    min-height: calc(100vh - 70px); 
    background: url('/images/logoMedico.webp') no-repeat;
    background-size: cover;
    width: 100%;
}


/* CAPA AZUL */
.overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 32, 96, 0.85);
}

/* CONTENIDO */
.login-content {
    position: relative;
    z-index: 2;
    min-height: calc(100vh - 70px);
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

/* CARD */
.login-card {
    max-width: 400px;
    margin: auto;
    border-radius: 12px;
    backdrop-filter: blur(10px);
    background: rgba(255,255,255,0.95);
}

</style>


<div class="login-container">

    <!-- OVERLAY -->
    <div class="overlay"></div>

    <!-- CONTENIDO -->
    <div class="login-content d-flex flex-column justify-content-center align-items-center">

        <!-- CARD LOGIN -->
        <div class="card login-card border-0 shadow">

            <div class="card-body p-5">

                <div class="text-center mb-4">
                    <i class="fa-solid fa-user-doctor fa-3x text-primary mb-3"></i>
                    <h5>Panel de acceso</h5>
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
                        <i class="fa-solid fa-right-to-bracket"></i> Iniciar Sesión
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
