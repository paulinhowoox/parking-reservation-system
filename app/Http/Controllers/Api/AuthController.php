<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Nette\Utils\Random;

class AuthController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function loginUser(Request $request)
    {
        try {
            $validateUser = Validator::make($request->only('name', 'email'),
            [
                'name' => ['required'],
                'email' => ['required', 'email']
            ]);
            if($validateUser->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation error',
                    'error' => $validateUser->errors()
                ], 401);
            }

            $user = User::where('email', $request->email)->first();

            if(is_null($user)) {
                $token = Random::generate(25);
                $user = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make(Str::random(15)),
                    'external_token' => $token
                ]);
            }

            return response()->json([
                'status' => true,
                'message' => 'Logado com sucesso',
                'token' => $user->external_token
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function firstPage(Request $request)
    {
        $user = User::where('external_token', request()->get('token'))->first();

        if(!is_null($user)) {
            $user = Auth::loginUsingId($user->id);
            return route('dashboard');
        }
    }
}
