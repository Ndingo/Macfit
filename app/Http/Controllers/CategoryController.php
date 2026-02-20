<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
   public function createcategory(Request $request)
    {
        $validated =$request->validate([
            'name' => 'required|string|unique:category,name',
            'description' => 'nullable|string|max:1000',
        ]);

        $category = new Category();
        $category->name = $validated['name'];
        $category->description = $validated['description'];

        try{
             $category->save();
             return response()->json($category);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to create category', 
                'message' => $e->getMessage()
                ]);
        }
    
    }


    public function readAllcategories(){
        try{
            $category = Category::join('categories', 'on',);
            return response()->json($category);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to retrieve category',
                'message' => $e->getMessage()
            ],);
        }
    }

  
    public function readcategory($id){

        try{
            $category = Category::findOrFail($id);
            return response()->json($category);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to retrieve category',
                'message' => $e->getMessage()
            ], 404);
        }
    }

    public function updatecategory(Request $request, $id){
        $validated = $request->validate([
            'name' => 'required|string' . $id,
            'description' => 'nullable|string|max:1000',
        ]);

        try{
            $exiscategory = Category::findOrFail($id);
            $exiscategory->name = $validated['name'];
            $exiscategory->description = $validated['description'];
            $exiscategory->save();

            return response()->json($exiscategory);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to update category',
                'message' => $e->getMessage()
            ],);
        }
    }

    public function deletecategory($id){
        try{
            $category =Category::findOrFail($id);
            $category->delete();
            return response()->json(['message' => 'category deleted successfully']);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to delete the category',
                'message' => $e->getMessage()
            ], );
        }
    }

}
