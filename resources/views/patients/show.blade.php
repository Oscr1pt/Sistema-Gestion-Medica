@extends('layouts.app')

@section('content')

<div class="container">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">
            <i class="fa-solid fa-user-injured text-primary"></i> Detalles del Paciente
        </h3>

        <a class="btn btn-outline-primary btn-sm" href="{{ route('patients.index') }}">
            <i class="fa fa-arrow-left"></i> Volver
        </a>
    </div>

    <!-- CARD PRINCIPAL -->
    <div class="card shadow border-0">

        <div class="card-body p-4">

            <div class="row g-4">

                <!-- NOMBRE -->
                <div class="col-md-6">
                    <div class="info-box">
                        <div>
                            <small class="text-muted">Nombre</small>
                            <h6 class="mb-0">{{ $patient->nombre_paciente }}</h6>
                        </div>
                    </div>
                </div>

                <!-- CEDULA -->
                <div class="col-md-6">
                    <div class="info-box">
                        <div>
                            <small class="text-muted">Cédula</small>
                            <h6 class="mb-0">{{ $patient->cedula }}</h6>
                        </div>
                    </div>
                </div>

                <!-- TELEFONO -->
                <div class="col-md-6">
                    <div class="info-box">
                        <div>
                            <small class="text-muted">Teléfono</small>
                            <h6 class="mb-0">{{ $patient->telefono }}</h6>
                        </div>
                    </div>
                </div>

                <!-- EMAIL -->
                <div class="col-md-6">
                    <div class="info-box">
                        <div>
                            <small class="text-muted">Email</small>
                            <h6 class="mb-0">{{ $patient->email }}</h6>
                        </div>
                    </div>
                </div>

                <!-- DIRECCION -->
                <div class="col-md-12">
                    <div class="info-box">
                        <div>
                            <small class="text-muted">Dirección</small>
                            <h6 class="mb-0">{{ $patient->direccion }}</h6>
                        </div>
                    </div>
                </div>

                <!-- FECHA -->
                <div class="col-md-12">
                    <div class="info-box">
                        <div>
                            <small class="text-muted">Fecha de Registro</small>
                            <h6 class="mb-0">
                                {{ $patient->created_at->format('d/m/Y h:i A') }}
                            </h6>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

</div>

<!-- ESTILOS -->
<style>
.info-box {
    display: flex;
    align-items: center;
    gap: 15px;
    background: #f8f9fa;
    padding: 15px;
    border-radius: 10px;
    transition: 0.2s;
}

.info-box i {
    font-size: 22px;
}
</style>

@endsection