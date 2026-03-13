<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::paginate(10);

        $campos = [
            "name" => "Nombre",
            "description" => "Descripción",
            "start_date" => "Fecha de inicio",
            "hours" => "Horas"
        ];

        return view('projects.index', compact('projects', 'campos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('projects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProjectRequest $request)
    {
        $datos = $request->input();
        Project::create($datos);

        return redirect()->route('projects.index')
            ->with('success', '¡Proyecto creado correctamente!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        $page = request()->get('page');

        return view('projects.edit', compact('project', 'page'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProjectRequest $request, Project $project)
    {
        $page = request()->get('page');

        $datos = $request->input();
        $project->update($datos);

        return redirect()->route('projects.index', ['page' => $page])
            ->with('success', '¡Proyecto actualizado correctamente!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        $page = request()->get('page');

        $lastpage = Project::paginate()->lastPage();
        if ($page > $lastpage) {
            $page--;
        }

        $project->delete();

        return redirect()->route('projects.index', ['page' => $page])
            ->with('success', '¡Proyecto borrado correctamente!');
    }
}
