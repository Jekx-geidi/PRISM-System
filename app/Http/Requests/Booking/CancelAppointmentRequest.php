<?php

namespace App\Http\Requests\Booking;

use App\Models\Appointment;
use Illuminate\Auth\Access\Response;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class CancelAppointmentRequest extends FormRequest
{
    /**
     * Runs before validation so another resident's appointment returns 404, not 403 or 422.
     */
    public function authorize(): Response
    {
        $appointment = $this->route('appointment');

        return $appointment instanceof Appointment ? Gate::inspect('cancelOwn', $appointment) : Response::denyAsNotFound();
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'version' => ['required', 'integer', 'min:1'],
            'reason' => ['nullable', 'string', 'max:500'],
        ];
    }
}
