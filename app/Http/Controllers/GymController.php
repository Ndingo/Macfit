<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Gym;
use Illuminate\Http\Request;

class GymController extends Controller
{
    public function createGym(Request $request)
    {
        $validated =$request->validate([
            'name' => 'required|string',
            'longitude'=>'required|string',
            'latitude'=>'required|string',
            'description' => 'string|max:1000',
        ]);

        $gym = new Gym();
        $gym->name = $validated['name'];
        $gym->longitude = $validated['name'];
        $gym->latitude = $validated['name'];
        $gym->description = $validated['description'];

        try{
             $gym->save();
             return response()->json($gym);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to create gym', 
                'message' => $e->getMessage()
                ]);
        }
    
    }


    public function readAllGyms(){
        try{
            $gyms = Gym::all();
            return response()->json($gyms);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to retrieve gyms',
                'message' => $e->getMessage()
            ],);
        }
    }

  
    public function readGym($id){

        try{
            $gym = Gym::findOrFail($id);
            return response()->json($gym);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to retrieve gym',
                'message' => $e->getMessage()
            ], 404);
        }
    }

    public function updateGym(Request $request, $id){
        $validated = $request->validate([
            'name' => 'required|string,' . $id,
            'longitude'=>'required|string',
            'latitude'=>'required|string',
            'description' => 'nullable|string|max:1000',
        ]);

        try{
            $gym = Gym::findOrFail($id);
            $gym->name = $validated['name'];
            $gym->longitude = $validated['name'];
            $gym->latitude = $validated['name'];
            $gym->description = $validated['description'];
            $gym->save();

            return response()->json($gym);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to update gym',
                'message' => $e->getMessage()
            ],);
        }
    }

    public function deleteGym($id){
        try{
            $gym = Gym::findOrFail($id);
            $gym->delete();
            return response()->json(['message' => 'Gym deleted successfully']);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to delete the gym',
                'message' => $e->getMessage()
            ], );
        }
    }
}
