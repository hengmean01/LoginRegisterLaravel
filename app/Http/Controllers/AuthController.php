<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $req){
        $req->validate([
            'first_name' => ['required', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'gender' => ['required', 'string', 'max:7'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
        $user = new User();
        $user->email = $req->input('email');
        $user->role_id = 2;
        $user->password = Hash::make($req->input('password'));
        $user->save();
        $user->profile()->create([
            'first_name' => $req->input('first_name'),
            'last_name' => $req->input('last_name'), 
            'gender' => $req->input('gender')
        ]);  
        
        //$token = $user->createToken($user->id)->plainTextToken;
        return response()->json([
            'result' => true,
            'message' => 'Add Successfully',
            'data' => [
                'id' => $user->id,
                'first_name' => $user->profile->first_name,
                'last_name' => $user->profile->last_name,
                'gender' => $user->profile->gender,
                'email' => $user->email,
                //'token' => $token
            ]
        ]);
    }

    public function login(Request $req){
        $req->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string']
        ]);

        //check(compare) email from input key to database and store id, email, password
        $user = User::where('email', $req->input('email'))->first(['id', 'email', 'password']);
        if(!$user){
            return response()->json([
                'result' => false,
                'message' => 'User not found',
            ]);
        }

        //check password from input field to password that $user store
        if(!Hash::check($req->input('password'), $user->password)){
            return response()->json([
                'result' => false,
                'message' => 'Password not match',
            ]);
        }

        //confirm that user already login so they can use endpoint in postman
        $token = $user->createToken($user->id)->plainTextToken;
        return response()->json([
            'result' => true,
            'message' => 'Login successfully',
            'data' => [
                'email' => $user->email,
                'token' => $token
            ]
        ]);
    }

    public function logout(Request $req){

        //delete login token
        $req->user('sanctum')->currentAccessToken()->delete();
        return response()->json([
            'result' => true,
            'message' => 'Logout successfully'
        ]);
    }
}
