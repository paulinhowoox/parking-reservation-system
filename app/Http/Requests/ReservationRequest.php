<?php

namespace App\Http\Requests;

use App\Enums\ReservationStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class ReservationRequest extends FormRequest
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
        return [
            'user_id' => ['required', 'integer'],
            'car_id' => ['required', 'integer'],
            // 'parking_lot_id' => ['required', 'integer'],
            'start_time' => 'required|date_format:Y-m-d H:i|after_or_equal:' . now()->addMinutes(15)->format('Y-m-d H:i'),
            'end_time'   => 'required|date_format:Y-m-d H:i|after:start_time',
            'expires_at' => 'nullable|date_format:Y-m-d H:i',
            'status' => ['required', new Enum(ReservationStatus::class)]
        ];
    }

    public function messages(): array
    {
        return [
            'start_time.after_or_equal' => 'A reserva não pode ser feita para uma data passada.',
            'end_time.after' => 'O horário final deve ser depois do horário inicial.'
        ];
    }
}
