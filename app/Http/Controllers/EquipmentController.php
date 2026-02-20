<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
      public function createEquipment(Request $request)
    {
        $validated =$request->validate([
            'name' => 'required|string',
            'usage' => 'required|string',
            'model_no' => 'required|string',
            'value' => 'required|string',
            'status' => 'required|string',
            
        ]);

        $equipment = new Equipment();
        $equipment->name = $validated['name'];
        $equipment->usage = $validated['usage'];
        $equipment->model_no = $validated['model_no'];
        $equipment->value = $validated['value'];
        $equipment->status = $validated['status'];
     

        try{
             $equipment->save();
             return response()->json($equipment);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to create equipment', 
                'message' => $e->getMessage()
                ]);
        }
    
    }


    public function readAllEquipments(){
        try{
            $equipments = Equipment::all();
            return response()->json($equipments);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to retrieve equipments',
                'message' => $e->getMessage()
            ],);
        }
    }

  
    public function readEquipment($id){

        try{
            $equipment = Equipment::findOrFail($id);
            return response()->json($equipment);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to retrieve equipment',
                'message' => $e->getMessage()
            ], 404);
        }
    }

    public function updateEquipment(Request $request, $id){
        $validated = $request->validate([
            'name' => 'required|string,' . $id,
            'usage' => 'required|string',
            'model_no' => 'required|string',
            'value' => 'required|string',
            'status' => 'required|string',
        ]);

        try{
            $equipment = Equipment::findOrFail($id);
            $equipment->name = $validated['name'];
            $equipment->usage = $validated['usage'];
            $equipment->model_no = $validated['model_no'];
            $equipment->value = $validated['value'];
            $equipment->status = $validated['status'];
            $equipment->save();

            return response()->json($equipment);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to update equipment',
                'message' => $e->getMessage()
            ],);
        }
    }

    public function deleteEquipment($id){
        try{
            $equipment = Equipment::findOrFail($id);
            $equipment->delete();
            return response()->json(['message' => 'Equipment deleted successfully']);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to delete the equipment',
                'message' => $e->getMessage()
            ], );
        }
    }
}
