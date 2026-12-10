<?php

namespace App\Http\Requests\Booking;

use App\Models\Service;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateServiceStaffRequest extends FormRequest
{
    public function authorize(): bool
    {
        $service = $this->route('service');

        return $service instanceof Service && ($this->user()?->can('update', $service) ?? false);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'staff_ids' => ['sometimes', 'array', 'max:100'],
            'staff_ids.*' => ['uuid'],
        ];
    }

    /**
     * @return list<string>
     */
    public function staffIds(): array
    {
        /** @var list<string> $ids */
        $ids = array_values($this->validated('staff_ids', []));

        return $ids;
    }
}
