<?php

namespace App\Http\Controllers;

use App\Models\UserProfile;
use Illuminate\Http\Request;

class UserProfileController extends Controller
{
    public function index(){
        $userProfile = new UserProfile();
        $userProfile = $userProfile->get();
        return response()->json([
            'result' => true,
            'message' => "Got user profiles successfully.",
            'data' => $userProfile
        ]);
    }
    public function show($id){
        $userProfile = UserProfile::where('user_id', $id)->first();
        if(!$userProfile){
            return response()->json([
                'result' => false,
                'message' => "User profile not found.",
            ], 404);
        }
        return response()->json([
            'result' => true,
            'message' => "Got user profile successfully.",
            'data' => $userProfile
        ]);
    }
    public function update(Request $req, $id){
        $userProfile = UserProfile::where('user_id', $id)->first();
        if(!$userProfile){
            return response()->json([
                'result' => false,
                'message' => "User profile not found.",
            ], 404);
        }
        $userProfile->update([
            'first_name' => $req->input('first_name'),
            'last_name' => $req->input('last_name'),
            'gender' => $req->input('gender'),
        ]);
        return response()->json([
            'result' => true,
            'message' => "Updated user profile successfully.",
            'data' => $userProfile
        ]);
    }

    public function destroy($id){
        $userProfile = UserProfile::where('user_id', $id)->first();
        if(!$userProfile){
            return response()->json([
                'result' => false,
                'message' => "User profile not found.",
            ], 404);
        }
        $userProfile->delete();
        return response()->json([
            'result' => true,
            'message' => "Deleted user profile successfully.",
        ]);
    }
}
