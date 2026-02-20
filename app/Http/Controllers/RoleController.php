<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function createRole(Request $request)
    {
        $validated =$request->validate([
            'name' => 'required|string|unique:roles,name',
            'description' => 'nullable|string|max:1000',
        ]);

        $role = new Role();
        $role->name = $validated['name'];
        $role->description = $validated['description'];

        try{
             $role->save();
             return response()->json($role);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to create role', 
                'message' => $e->getMessage()
                ]);
        }
    
    }


    public function readAllRoles(){
        try{
            $roles = Role::all();
            return response()->json($roles);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to retrieve roles',
                'message' => $e->getMessage()
            ],);
        }
    }

  
    public function readRole($id){

        try{
            $role = Role::findOrFail($id);
            return response()->json($role);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to retrieve role',
                'message' => $e->getMessage()
            ], 404);
        }
    }

    public function updateRole(Request $request, $id){
        $validated = $request->validate([
            'name' => 'required|string,' . $id,
            'description' => 'nullable|string|max:1000',
        ]);

        try{
            $exisrole = Role::findOrFail($id);
            $exisrole->name = $validated['name'];
            $exisrole->description = $validated['description'];
            $exisrole->save();

            return response()->json($exisrole);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to update role',
                'message' => $e->getMessage()
            ],);
        }
    }

    public function deleteRole($id){
        try{
            $role = Role::findOrFail($id);
            $role->delete();
            return response()->json(['message' => 'Role deleted successfully']);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to delete the role',
                'message' => $e->getMessage()
            ], );
        }
    }
}
