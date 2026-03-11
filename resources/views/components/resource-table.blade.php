<?php
@props([
    'resource' => "",      // nombre del recurso (ej: "students")
    'campos' => [],        // array asociativo 'nombre_campo' => 'Título de columna'
    'filas' => []          // array de objetos o modelos
])

<a href="{{ route("$resource.create") }}" class="btn btn-primary mb-4">
    Añadir {{ ucfirst($resource) }}
</a>

<div class="overflow-x-auto">
    <table class="table table-xs table-pin-rows table-pin-cols w-full">
        <thead>
        <tr>
            @foreach($campos as $titulo)
                <th>{{ $titulo }}</th>
            @endforeach
            <th colspan="2">Acciones</th>
        </tr>
        </thead>
        <tbody>
        @foreach($filas as $fila)
            <tr>
                @foreach($campos as $atributo => $titulo)
                    <td>{{ $fila->{$atributo} }}</td>
                @endforeach
                <td>
                    <a href="{{ route("$resource.edit", $fila->id) }}" class="btn btn-primary">Editar</a>
                </td>
                <td>
                    <form action="{{ route("$resource.destroy", $fila->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-warning"
                                onclick="return confirm('¿Seguro que quieres borrar?')">
                            Borrar
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
