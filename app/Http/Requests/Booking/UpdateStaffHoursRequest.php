<?php

namespace App\Http\Requests\Booking;

use App\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

/**
 * Weekly hours: hours[day][n][start|end] as HH:MM, day 1 (Monday) to 7 (Sunday).
 * Blank rows are ignored so the form can offer spare rows for breaks.
 */
class UpdateStaffHoursRequest extends FormRequest
{
    public const RANGES_PER_DAY = 3;

    public function authorize(): bool
    {
        $staff = $this->route('staff');

        return $staff instanceof User && ($this->user()?->can('manageSchedule', $staff) ?? false);
    }

    protected function prepareForValidation(): void
    {
        $hours = $this->input('hours', []);
        $clean = [];

        if (is_array($hours)) {
            foreach ($hours as $day => $ranges) {
                if (! is_array($ranges)) {
                    continue;
                }
                foreach ($ranges as $range) {
                    $start = is_array($range) ? trim((string) ($range['start'] ?? '')) : '';
                    $end = is_array($range) ? trim((string) ($range['end'] ?? '')) : '';
                    if ($start === '' && $end === '') {
                        continue;
                    }
                    $clean[$day][] = ['start' => $start, 'end' => $end];
                }
            }
        }

        $this->merge(['hours' => $clean]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'hours' => ['present', 'array'],
            'hours.*' => ['array', 'max:'.self::RANGES_PER_DAY],
            'hours.*.*.start' => ['required', 'date_format:H:i'],
            'hours.*.*.end' => ['required', 'date_format:H:i'],
        ];
    }

    /**
     * @return list<Closure(Validator): void>
     */
    public function after(): array
    {
        return [function (Validator $validator): void {
            foreach (array_keys((array) $this->input('hours', [])) as $day) {
                if (! in_array((string) $day, ['1', '2', '3', '4', '5', '6', '7'], true)) {
                    $validator->errors()->add('hours', __('Unknown day of the week.'));
                }
            }
        }];
    }

    /**
     * @return array<int, list<array{start: string, end: string}>>
     */
    public function days(): array
    {
        $days = [];
        foreach ((array) $this->validated('hours', []) as $day => $ranges) {
            foreach ($ranges as $range) {
                $days[(int) $day][] = ['start' => (string) $range['start'], 'end' => (string) $range['end']];
            }
        }

        return $days;
    }
}
