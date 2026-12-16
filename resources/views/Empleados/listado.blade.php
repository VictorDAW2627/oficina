@extends('landing.layouts.landing')

@section('title', 'Listado de empleados')

@section('header')
    <h1 class="titulo">Nuestros empleados</h1>
@endsection

@section('content')
    <div class="tabla-contenedor">
        <table class="tabla-empleados">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Cumpleaños</th>
                    <th>Contratacion</th>
                    <th>Salario</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($employees as $employee)
                    <tr>
                        <td class="nombre">{{ $employee->emp_firstname }} {{ $employee->emp_lastname }}</td>
                        <td>{{ $employee->emp_birth_date->format('d/m/Y') }}</td>
                        <td>{{ $employee->emp_hire_date->format('d/m/Y') }}</td>
                        <td class="salario">{{ number_format($employee->salary, 2, ',', '.') }}€</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="sin-empleados">
                            No hay empleados registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="paginacion">
        {{ $employees->links() }}
    </div>

@endsection