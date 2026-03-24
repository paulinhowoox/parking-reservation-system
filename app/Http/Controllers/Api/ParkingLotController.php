<?php

namespace App\Http\Controllers\Api;

use App\Data\AvailabilityData;
use App\Enums\ParkingLotStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\ParkingLotRequest;
use App\Http\Resources\ParkingLotResource;
use App\Models\ParkingLot;
use App\Services\ReservationService;
use Illuminate\Http\Request;

class ParkingLotController extends Controller
{
    public function __construct(private ReservationService $reservation){}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $parkings = ParkingLotResource::collection(ParkingLot::orderBy('name', 'asc')->paginate(10));

        return $parkings;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ParkingLotRequest $request)
    {
        $data = $request->validated();
        $data['status'] = ParkingLotStatus::ACTIVE;

        $parking = ParkingLot::create($data);

        if ($parking) {
            return response()->json([
                'type' => 'success',
                'title' => 'Sucesso',
                'message' => "Estacionamento cadastrado com sucesso!"
            ], 200);
        } else {
            return response()->json([
                'type' => 'error',
                'title' => 'Erro',
                'message' => "Algo deu errado!"
            ], 422);
        }

        return response()->json($parking, 201);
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
    public function update(Request $request, $id)
    {
        $parking = ParkingLot::findOrFail($id);

        if (!$parking) {
            return back()->with('error', 'Estacionamento não encontrado');
        }

        $parking->update($request->all());

        if ($parking) {
            return response()->json([
                'type' => 'success',
                'title' => 'Sucesso',
                'message' => "Estacionamento atualizado com sucesso!"
            ], 200);
        } else {
            return response()->json([
                'type' => 'error',
                'title' => 'Erro',
                'message' => "Algo deu errado!"
            ], 422);
        }

        return response()->json($parking, 200);
    }

    public function availability(Request $request)
    {
        $validated = $request->validate([
            'start' => ['required', 'date'],
            'end' => ['required', 'date', 'after:start'],
            'active' => ['nullable', 'boolean'],
            'open_now' => ['nullable', 'boolean'],
        ]);

        $data = AvailabilityData::fromArray($validated);

        return response()->json(
            $this->reservation->availability($data)
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $parking = ParkingLot::findOrFail($id);

        if (!$parking) {
            return back()->with('error', 'Estacionamento não encontrado.');
        }

        $parking->delete();

        if ($parking) {
            return response()->json([
                'type' => 'success',
                'title' => 'Sucesso',
                'message' => "Estacionamento excluído com sucesso!"
            ], 200);
        } else {
            return response()->json([
                'type' => 'error',
                'title' => 'Erro',
                'message' => "Algo deu errado!"
            ], 422);
        }

        return response()->json(null, 204);
    }
}
