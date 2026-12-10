<?php

namespace App\Http\Requests\Booking;

use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Absence range entered as local (Asia/Manila) date-times from datetime-local inputs.
 */
class StoreUnavailabilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        $staff = $this->route('staff');

        return $staff instanceof User && ($this->user()?->can('manageSchedule', $staff) ?? false);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'starts_at' => ['required', 'date_format:Y-m-d\TH:i'],
            'ends_at' => ['required', 'date_format:Y-m-d\TH:i', 'after:starts_at'],
            'reason' => ['required', 'string', 'max:200'],
        ];
    }

    public function startsAt(): CarbonImmutable
    {
        return $this->local((string) $this->validated('starts_at'));
    }

    public function endsAt(): CarbonImmutable
    {
        return $this->local((string) $this->validated('ends_at'));
    }

    private function local(string $value): CarbonImmutable
    {
        return CarbonImmutable::createFromFormat('Y-m-d\TH:i', $value, (string) config('prism.display_timezone'))
            ?: throw new \UnexpectedValueException('Invalid date-time.');
    }
}
