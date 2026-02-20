<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Bundle;
use Illuminate\Http\Request;

class BundleController extends Controller
{
    public function createBundle(Request $request)
    {
        $validated =$request->validate([
            'name' => 'required|string',
            'start_time'=> 'required|',
            'duration' => 'required|',
            'description' => 'string|max:1000',
            'category_id' => 'required|exists:categories,id',
        ]);

        $bundle = new Bundle();
        $bundle->name = $validated['name'];
        $bundle->start_time = $validated['start_time'];
        $bundle->duration = $validated['duration'];
        $bundle->description = $validated['description'];
        $bundle->category_id =$validated['category_id'];

        try{
             $bundle->save();
             return response()->json($bundle);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to create bundle', 
                'message' => $e->getMessage()
                ]);
        }
    
    }


    public function readAllBundles(){
        try{
            $bundles = Bundle::join('categories', 'bundles.category_id', '=', 'categories.id')
                            ->select('bundles.*','categories.name as category_name')
                            ->get();
                            
            return response()->json($bundles);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to retrieve bundles',
                'message' => $e->getMessage()
            ],);
        }
    }

  
    public function readBundle($id){

        try{
            $bundle = Bundle::join('categories', 'bundles.category_id', '=', 'categories.id')
                            ->select('bundles.*','categories.name as category_name')
                            ->where('bundles.id', $id)
                            ->first();
            
            return response()->json($bundle);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to retrieve bundle',
                'message' => $e->getMessage()
            ], 404);
        }
    }

    public function updateBundle(Request $request, $id){
        $validated = $request->validate([
            'name' => 'required|string,' . $id,
            'start_time'=> 'required|',
            'duration' => 'required|',
            'description' => 'string|max:1000',
            'category_id' => 'required|exists:categories,id',
        ]);

        try{
             $bundle = Bundle::findOrFail($id);
        $bundle->name = $validated['name'];
        $bundle->start_time = $validated['start_time'];
        $bundle->duration = $validated['duration'];
        $bundle->description = $validated['description'];
        $bundle->category_id =$validated['category_id'];


            return response()->json($bundle);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to update bundle',
                'message' => $e->getMessage()
            ],);
        }
    }

    public function deleteBundle($id){
        try{
            $bundle = Bundle::findOrFail($id);
            $bundle->delete();
            return response()->json(['message' => 'Bundle deleted successfully']);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to delete the bundle',
                'message' => $e->getMessage()
            ], );
        }
    }
    
}
