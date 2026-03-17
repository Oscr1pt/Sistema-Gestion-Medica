@extends('layouts.app')

@section('content')

<div class="container-fluid">

<h3 class="text-center mb-4">
<i class="fa-solid fa-hospital"></i> Bienvenido {{ Auth::user()->name }}
</h3>

    <!-- TARJETAS -->
    <div class="row mb-4">

        <div class="col-md-3">
            <div class="card text-white bg-primary shadow">
                <div class="card-body">
                    <h5><i class="fa-solid fa-user-injured"></i> Pacientes</h5>
                    <h3>120</h3>
                    <small>Registrados</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-success shadow">
                <div class="card-body">
                    <h5><i class="fa-solid fa-calendar-check"></i> Citas Hoy</h5>
                    <h3>25</h3>
                    <small>Programadas</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-warning shadow">
                <div class="card-body">
                    <h5><i class="fa-solid fa-user-doctor"></i> Médicos</h5>
                    <h3>8</h3>
                    <small>Activos</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-danger shadow">
                <div class="card-body">
                    <h5><i class="fa-solid fa-clock"></i> Citas Pendientes</h5>
                    <h3>14</h3>
                    <small>Por atender</small>
                </div>
            </div>
        </div>

    </div>


    <!-- GRAFICOS -->
    <div class="row">

        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header">
                    Citas por Mes
                </div>

                <div class="card-body">
                    <canvas id="chartCitas"></canvas>
                </div>

            </div>
        </div>


        <!-- ACTIVIDAD -->
        <div class="col-md-4">

            <div class="card shadow">

                <div class="card-header">
                    Actividad Reciente
                </div>

                <div class="card-body">

                    <ul class="list-group">

                        <li class="list-group-item">
                            Nueva cita registrada
                        </li>

                        <li class="list-group-item">
                            Nuevo paciente agregado
                        </li>

                        <li class="list-group-item">
                            Cita completada
                        </li>

                        <li class="list-group-item">
                            Médico agregado
                        </li>

                    </ul>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- CHART -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('chartCitas');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Ene','Feb','Mar','Abr','May','Jun'],
        datasets: [{
            label: 'Citas médicas',
            data: [10,20,15,30,40,35],
            borderWidth: 3
        }]
    }
});

</script>

@endsection