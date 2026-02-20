<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
     public function createSubscription(Request $request)
    {
        $validated =$request->validate([
            'name' => 'required|string',
            'users_id' => 'required',
            'bundle_id' => 'required',
            'description' => 'nullable|string|max:1000',
        ]);

        $subscription = new Subscription();
        $subscription->name = $validated['name'];
        $subscription->users_id = $validated['user_id'];
        $subscription->bundle_id = $validated['bundle_id'];
        $subscription->description = $validated['description'];

        try{
             $subscription->save();
             return response()->json($subscription);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to create subscription', 
                'message' => $e->getMessage()
                ]);
        }
    
    }


    public function readAllSubscriptions(){
        try{
            $subscriptions = Subscription::all();
            return response()->json($subscriptions);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to retrieve subscriptions',
                'message' => $e->getMessage()
            ],);
        }
    }

  
    public function readSubscription($id){

        try{
            $subscription = Subscription::findOrFail($id);
            return response()->json($subscription);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to retrieve subscription',
                'message' => $e->getMessage()
            ], 404);
        }
    }

    public function updateSubscription(Request $request, $id){
        $validated = $request->validate([
            'name' => 'required|string,' . $id,
            'users_id' => 'required',
            'bundle_id' => 'required',
            'description' => 'nullable|string|max:1000',
        ]);

        try{
            $exissubscription = Subscription::findOrFail($id);
            $exissubscription->name = $validated['name'];
            $exissubscription->users_id = $validated['user_id'];
            $exissubscription->bundle_id = $validated['bundle_id'];
            $exissubscription->description = $validated['description'];
            $exissubscription->save();

            return response()->json($exissubscription);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to update subscription',
                'message' => $e->getMessage()
            ],);
        }
    }

    public function deleteSubscription($id){
        try{
            $subscription = Subscription::findOrFail($id);
            $subscription->delete();
            return response()->json(['message' => 'Subscription deleted successfully']);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Failed to delete the subscription',
                'message' => $e->getMessage()
            ], );
        }
    }
}
