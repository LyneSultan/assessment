<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    function get_users() {
        $users = User::all();

        return response()->json([
            "users" => $users
        ]);
    }

    function get_user($id) {
        $user = User::find($id);

        return response()->json([
            "users" => $user
        ]);
    }

    function create_user(Request $request) {
        $request->validate([
            'name' => 'required|string',
            'password' => 'required|string',
            'email' => 'required|string|email',
        ]);
        $user = User::create([
            "name" => $request->name,
            "password" => $request->password,
            "email" => $request->email,
        ]);

        return response()->json([
            "new_user" => $user
        ]);
    }

    function update_user($id,Request $request,) {

        $request->validate([
            'name' => 'required|string',
            'password' => 'required|string',
            'email' => 'required|string|email',
        ]);

        $user = User::find($id)->update([
            "name" => $request->name,
            "password" => $request->password,
            "email" => $request->email,
        ]);

        return response()->json([
            "updated_course" => $course
        ]);
    }

    function delete_user($id) {
        $user = User::find($id)->delete();

        return response()->json([
            "deleted_course" => $course
        ]);
    }
}
