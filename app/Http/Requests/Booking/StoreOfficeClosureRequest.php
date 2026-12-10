<?php

namespace App\Http\Requests\Booking;

use App\Models\Service;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOfficeClosureRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Same authority as the service catalog: admin only.
        return $this->user()?->can('create', Service::class) ?? false;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'date' => ['required', 'date_format:Y-m-d', Rule::unique('office_closures', 'date')],
            'reason' => ['required', 'string', 'max:200'],
        ];
    }

    public function messages(): array
    {
        return ['date.unique' => __('The office is already marked closed on this date.')];
    }
}
