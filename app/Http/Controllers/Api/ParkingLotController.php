<?php

namespace App\Http\Controllers\Api;

use App\Data\AvailabilityData;
use App\Data\ParkingLotData;
use App\Data\UpdateParkingLotData;
use App\Http\Controllers\Controller;
use App\Http\Requests\ParkingLotRequest;
use App\Http\Resources\ParkingLotResource;
use App\Models\ParkingLot;
use App\Services\ParkingLotService;
use App\Services\ReservationService;
use Illuminate\Http\Request;

class ParkingLotController extends Controller
{
    public function __construct(private ReservationService $reservation, private ParkingLotService $parkingLotService){}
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
        $parking = $this->parkingLotService->create(
            ParkingLotData::fromArray($request->validated())
        );

        return $this->success(
            $parking,
            'Parking lot created successfully',
            201
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ParkingLotRequest $request, ParkingLot $parkingLot)
    {
        $parking = $this->parkingLotService->update(
            $parkingLot,
            UpdateParkingLotData::fromArray($request->validated())
        );

        return $this->success(
            $parking,
            'Parking lot updated successfully'
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ParkingLot $parkingLot)
    {
        $this->parkingLotService->delete($parkingLot);

        return $this->success(
            null,
            'Parking lot deleted successfully',
            204
        );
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
}
