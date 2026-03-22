@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2></h2>Pacientes
            </div>
            <div class="pull-right">
                <a class="btn btn-success btn-sm mb-2" href="{{ route('patients.create') }}">
                    <i class="fa fa-plus"></i> Crear Nuevo Paciente
                </a>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered">
        <tr>
            <th>id</th>
            <th>Cedula</th>
            <th>Nombre del Paciente</th>
            <th>Teléfono</th>
            <th width="280px">Acciones</th>
        </tr>
        @foreach ($patients as $patient)
            <tr>
                <td>{{ $patient->id }}</td>
                <td>{{ $patient->cedula }}</td>
                <td>{{ $patient->nombre_paciente }}</td>
                <td>{{ $patient->telefono }}</td>

                <td>
                    <a class="btn btn-info btn-sm" href="{{ route('patients.show', $patient->id) }}">
                        <i class="fa-solid fa-list"></i> Show
                    </a>

                    <a class="btn btn-primary btn-sm" href="{{ route('patients.edit', $patient->id) }}">
                        <i class="fa-solid fa-pen-to-square"></i> Edit
                    </a>

                    <form method="POST" action="{{ route('patients.destroy', $patient->id) }}" style="display:inline">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="fa-solid fa-trash"></i> Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>

    {!! $patients->links() !!}

@endsection