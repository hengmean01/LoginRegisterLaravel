<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = new User;
        $users = $users->get();
        return response()->json([
            'result' => true,
            'message' => "Got users successfully.",
            'data' => $users
        ]);
    }
    public function show($id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json([
                'result' => false,
                'message' => "User not found.",
            ], 404);
        }
        return response()->json([
            'result' => true,
            'message' => "Got user successfully.",
            'data' => $user
        ]);
    }

    public function update(Request $req, $id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json([
                'result' => false,
                'message' => "User not found.",
            ], 404);
        }
        $user->update([
            'email' => $req->input('email')
        ]);
        return response()->json([
            'result' => true,
            'message' => "Updated user successfully.",
            'data' => $user
        ]);
    }

    public function destroy($id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json([
                'result' => false,
                'message' => "User not found.",
            ], 404);
        }
        $user->delete();
        return response()->json([
            'result' => true,
            'message' => "Deleted user successfully.",
        ]);
    }
}
