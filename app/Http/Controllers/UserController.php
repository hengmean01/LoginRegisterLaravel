<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(){
        $users = new User;
        $users = $users->with(['profile','role'])->get(); 
        return response()->json([
            'result' => true,
            'message' => "Got users successfully.",
            'data' => $users
        ]);
    }
}
