<?php

namespace App\Http\Controllers\Api;

use App\Data\ReservationData;
use App\Exceptions\InvalidReservationTimeException;
use App\Http\Controllers\Controller;
use App\Http\Requests\ReservationRequest;
use App\Models\ParkingLot;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function __construct(private ReservationService $reservationService)
    {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reservations = Reservation::orderBy('start_time', 'asc');
        $reservations = $reservations->paginate(10);

        return $reservations;
    }

    /**
     * Store a newly created resource in storage.
     */

    public function reservations(ReservationRequest $request, ParkingLot $parkingLot)
    {
        $reservationData = ReservationData::fromArray($request->validated());

        try {
            $reservation = $this->reservationService->reservation(
                $parkingLot,
                $reservationData
            );

            return response()->json([
                'message' => 'Reservation created successfully',
                'data' => $reservation
            ], 201);

        } catch (InvalidReservationTimeException $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 422);
        }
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
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
