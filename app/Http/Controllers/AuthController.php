<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use League\Config\Exception\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'=>'required|string|max:40',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|string|min:4|max:15|confirmed'
        ]);

        $user = new User();
        $user->name = $validated['name'];
        $user->email = $validated['email'];

         $user->password = Hash::make($validated['password']);

        try{
            $user->save();
            return response()->json($user);
        }
        catch(\Exception $e){
            return response()->json([
                'error' => 'Registration failed',
                'message' => $e->getMessage()
            ]);
        }


    }


    public function login(Request $request)
    {
        $validated = $request->validate([
            'email'=>'required|email',
            'password'=>'required|string|min:4'
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'error' => 'Invalid Credentials'], 401);
        }

        $token = $user->createToken("auth_token")->plainTextToken;  

        return response()->json([
            'message' => 'Login successful',
            'token' => $token,
            'user' => $user,
        ], 201);
    }


    
}
