<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::orderBy('name', 'asc');
        $users = $users->paginate(10);

        return $users;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        $data = $request->validated();

        $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password'])
            ]);

        if ($user) {
            return response()->json([
                'type' => 'success',
                'title' => 'Sucesso',
                'message' => "Usuário cadastrado com sucesso!"
            ], 200);
        } else {
            return response()->json([
                'type' => 'error',
                'title' => 'Erro',
                'message' => "Algo deu errado!"
            ], 422);
        }

        return response()->json($user, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        if (!$user) {
            return back()->with('error', 'Usuário não encontrado.');
        }

        $user->update($request->all());

        if ($user) {
            return response()->json([
                'type' => 'success',
                'title' => 'Sucesso',
                'message' => "Usuário atualizado com sucesso!"
            ], 200);
        } else {
            return response()->json([
                'type' => 'error',
                'title' => 'Erro',
                'message' => "Algo deu errado!"
            ], 422);
        }

        return response()->json($user, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        if(!$user) {
            return back()->with('error', 'Usuário não encontrado.');
        }

        $user->delete();

        if ($user) {
            return response()->json([
                'type' => 'success',
                'title' => 'Sucesso',
                'message' => 'Usuário excluído com sucesso!'
            ], 200);
        } else {
            return response()->json([
                'type' => 'error',
                'title' => 'Erro',
                'message' => 'Algo deu errado!'
            ], 422);
        }

        return response()->json(null, 204);
    }
}
