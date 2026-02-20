<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Users;
use Illuminate\Http\Request;

class UsersController extends Controller
{
     public function createUsers(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|string|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role_id' => 'required|integer|exists:roles,id',
        ]);

        $users = new Users();
        $users->name = $validated['name'];
        $users->email = $validated['email'];
        $users->password = bcrypt($validated['password']);
        $users->role_id = $validated['role_id'];

        try{
             $users->save();
             return response()->json($users);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to create users', 
                'message' => $e->getMessage()
                ]);
        }
    
    }


    public function readAllUserss(){
        try{
            $userss = Users::all();
            return response()->json($userss);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to retrieve userss',
                'message' => $e->getMessage()
            ],);
        }
    }

  
    public function readUsers($id){

        try{
            $users = Users::findOrFail($id);
            return response()->json($users);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to retrieve users',
                'message' => $e->getMessage()
            ], 404);
        }
    }

    public function updateUsers(Request $request, $id){
        $validated = $request->validate([
            'name' => 'required|string,' . $id,
            'email' => 'required|string|email' . $id,
            'password' => 'nullable|string',
            'role_id' => 'required|integer',
        ]);

        try{    
            $exisusers = Users::findOrFail($id);
            $exisusers->name = $validated['name'];
            $exisusers->email = $validated['email'];
            if(isset($validated['password'])){
                $exisusers->password = bcrypt($validated['password']);
            }
            $exisusers->save();
            $exisusers->role_id = $validated['role_id'];

            return response()->json($exisusers);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to update users',
                'message' => $e->getMessage()
            ],);
        }
    }

    public function deleteUsers($id){
        try{
            $users = Users::findOrFail($id);
            $users->delete();
            return response()->json(['message' => 'Users deleted successfully']);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to delete the users',
                'message' => $e->getMessage()
            ], );
        }
    }
}
