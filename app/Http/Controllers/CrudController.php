<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CrudController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $resource)
    {
        //Recuperar todos los datos de resources
        $rol = config("resources.$resource");
        //consigo el nombre del recurso de la tabla correspondiente



        $resource_name=config("resources.$resource.resource") ?? $resource;

        $model="App\\Models\\".Str::studly(Str::singular($resource_name));

        //Obtengo una paginación de 5 registros del model , teniendo en cuenta segun el rol


        if (isset ($config['role'])) {
            $rol = $config['role'];
            $rows = $model::role($rol)->paginate(5);

        }else
            $rows = $model::paginate(5);


        //nombre de tabla
        $table=__("$resource.tabla");
        $fields=$model::getFields();
        //Nombre del las columnas y filas

        return view ("crud.index", compact('resource', 'rows', 'table', 'fields'));

    }


    public function store(string $resource,Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $resource, string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(string $resource, Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $resource, string $id)
    {
        //
    }

    public function create(string $resource){
        $table=__("$resource.table");
        return view ("$resource.create, compact('resource", 'table');
    }
}
