<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
class RoleController extends Controller
{
    public function store(Request $req){
        $req->validate([
            'name' => ['required', 'string', 'max:50'],
        ]);
        $role = new Role();
        $role->name= $req->input('name');
        $role->save();
        return response()->json([
            'result' => true,
            'message' => 'Add role Successfully',
            'data' => [
                'id' => $role->id,
                'name' => $role->name,
            ]
        ]);
    }

    public function index(){
        $role = new Role();
        $role = $role->get();
        return response()->json([
            'result' => true,
            'message' => "Got role successfully.",
            'data' => $role,
        ]);
        // hello 
    }

    public function update(Request $req, $id){
        $req->validate([
            'name' => ['required', 'string', 'max:50'],
        ]);
        $role = Role::find($id);
        $role->name= $req->input('name');
        $role->save();
        return response()->json([
            'result' => true,
            'message' => 'Update role Successfully',
            'data' => [
                'id' => $role->id,
                'name' => $role->name,
            ]
        ]);
    }

    public function destroy($id){
        $role = Role::find($id);
        $role->delete();
        return response()->json([
            'result' => true,
            'message' => 'Delete role Successfully',
        ]);
    }
}
