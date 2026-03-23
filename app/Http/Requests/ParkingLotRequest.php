<?php

namespace App\Http\Requests;

use App\Enums\ParkingLotStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ParkingLotRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        switch ($this->method()) {
            case 'POST':
                return [
                    'name' => ['required', 'min:3'],
                    'address' => ['required'],
                    'total_spots' => ['required'],
                    'price_per_hour' => ['required'],
                    'phone' => ['nullable'],
                    'mobile' => ['nullable'],
                    'opens_at' => ['nullable'],
                    'closes_at' => ['nullable'],
                    'open_24h' => ['required', 'boolean'],
                    'status' => ['required', Rule::in(ParkingLotStatus::ACTIVE, ParkingLotStatus::INACTIVE, ParkingLotStatus::MAINTENANCE)],
                    'latitude' => ['nullable'],
                    'longitude' => ['nullable']
                ];
            case 'PUT':
                return [
                    'name' => ['required', 'min:3'],
                    'address' => ['required'],
                    'total_spots' => ['required'],
                    'price_per_hour' => ['required'],
                    'phone' => ['nullable'],
                    'mobile' => ['nullable'],
                    'opens_at' => ['nullable'],
                    'closes_at' => ['nullable'],
                    'open_24h' => ['boolean'],
                    'status' => ['required', Rule::in(ParkingLotStatus::ACTIVE, ParkingLotStatus::INACTIVE, ParkingLotStatus::MAINTENANCE)],
                    'latitude' => ['nullable'],
                    'longitude' => ['nullable']
                ];
            default: // GET, PATCH, DELETE
                return [];
        }
    }
}
