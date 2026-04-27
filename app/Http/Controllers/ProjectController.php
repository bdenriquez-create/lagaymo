<?php
namespace App\Http\Controllers;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller {
    public function index() {
        return response()->json(Project::with('department')->get());
    }
    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string',
            'start_date' => 'required|date',
            'department_id' => 'required|exists:departments,id',
        ]);
        $project = Project::create($request->all());
        return response()->json($project, 201);
    }
    public function show($id) {
        return response()->json(Project::with('department')->findOrFail($id));
    }
    public function update(Request $request, $id) {
        $project = Project::findOrFail($id);
        $project->update($request->all());
        return response()->json($project);
    }
    public function destroy($id) {
        Project::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}