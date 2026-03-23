<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CarRequest;
use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cars = Car::orderBy('name', 'asc');
        $cars = $cars->paginate(10);

        return $cars;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CarRequest $request)
    {
        $data = $request->validated();
        // $user = auth()->user();
        // $data['user_id'] = 1;
        $car = Car::create($data);

        if($car) {
            return response()->json([
                'type' => 'success',
                'title' => 'Sucesso',
                'message' => 'Carro cadastrado com sucesso!'
            ], 200);
        } else {
            return response()->json([
                'type' => 'error',
                'title' => 'Erro',
                'message' => 'Algo deu errado!'
            ], 422);
        }

        return response()->json($car, 201);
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
        $user = auth()->user();
        $car = Car::findOrFail($id);
        $data['user_id'] = 1;

        if(!$car) {
            return back()->with('error', 'Erro ao encontrar carro.');
        }

        $car->update($data);

        if($car) {
            return response()->json([
                'type' => 'success',
                'title' => 'Sucesso',
                'message' => 'Carro atualizado com sucesso!'
            ], 200);
        } else {
            return response()->json([
                'type' => 'success',
                'title' => 'Sucesso',
                'message' => 'Algo deu errado!'
            ], 422);
        }

        return response()->json($car, 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $car = Car::findOrFail($id);

        if (!$car) {
            return back()->with('error', 'Erro ao encontrar carro.');
        }

        $car->delete();

        if ($car) {
            return response()->json([
                'type' => 'success',
                'title' => 'Sucesso',
                'message' => 'Carro excluído com sucesso!'
            ], 200);
        } else {
            return response()->json([
                'type' => 'success',
                'title' => 'Sucesso',
                'message' => 'Algo deu errado!'
            ], 422);
        }

        return response()->json($car, 201);
    }
}
