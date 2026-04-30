<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        return Project::with(['user','category'])->get();
    }

    public function store(Request $request)
    {
        $project = Project::create([
            'title' => $request->title,
            'description' => $request->description,
            'user_id' => $request->user_id,
            'category_id' => $request->category_id,
        ]);

        return response()->json($project, 201);
    }

    public function show($id)
    {
        return Project::with(['user','category'])->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $project->update($request->all());

        return response()->json($project);
    }

    public function destroy($id)
    {
        Project::destroy($id);

        return response()->json(['message' => 'Eliminado']);
    }
}