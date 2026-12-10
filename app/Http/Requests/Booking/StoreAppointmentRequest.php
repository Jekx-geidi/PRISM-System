<?php

namespace App\Http\Requests\Booking;

use App\Models\Appointment;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Resident booking. Resident identity and staff come from the server, never from the payload.
 */
class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Appointment::class) ?? false;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'service_id' => ['required', 'uuid', Rule::exists('services', 'id')->where('active', true)],
            'starts_at' => ['required', 'date_format:Y-m-d\TH:i:sP'],
            'purpose' => ['required', 'string', 'min:5', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'service_id.exists' => __('Choose an available service.'),
            'starts_at.required' => __('Choose an available time.'),
            'starts_at.date_format' => __('Choose an available time.'),
        ];
    }

    public function startsAt(): CarbonImmutable
    {
        return CarbonImmutable::parse((string) $this->validated('starts_at'))->utc();
    }
}
