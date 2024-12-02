<?php

namespace App\Http\Controllers;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    function get_projects() {
        $projects = Project::all();

        return response()->json([
            "projects" => $projects
        ]);
    }

    function get_project($id) {
        $project = Project::find($id);

        return response()->json([
            "project" => $project
        ]);
    }

    function create_project(Request $request) {
        $request->validate([
            'name' => 'required|string',
        ]);
        $user = User::create([
            "name" => $request->name,
        ]);

        return response()->json([
            "new_user" => $user
        ],200);
    }

    function update_project($id,Request $request,) {

        $request->validate([
            'name' => 'required|string',
        ]);

        $project = Project::find($id)->update([
            "name" => $request->name,
        ]);

        return response()->json([
            "update_project" => $project
        ],200);
    }

    function delete_project($id) {
        $project = Project::find($id)->delete();

        return response()->json([
            "delete_project" => $project
        ],200);
    }
}
