<?php

namespace App\Http\Requests\Booking;

use App\Models\Service;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        $service = $this->route('service');

        return $service instanceof Service
            ? $this->user()?->can('update', $service) ?? false
            : $this->user()?->can('create', Service::class) ?? false;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $service = $this->route('service');
        $ignore = $service instanceof Service ? $service->id : null;

        return [
            'code' => ['required', 'string', 'regex:/^SVC-\d{3}$/', Rule::unique('services', 'code')->ignore($ignore)],
            'name' => ['required', 'string', 'max:150', Rule::unique('services', 'name')->ignore($ignore)],
            'description' => ['required', 'string', 'max:2000'],
            'requirements_text' => ['required', 'string', 'max:2000'],
            'fee_text' => ['nullable', 'string', 'max:100'],
            'duration_minutes' => ['required', 'integer', Rule::in(Service::DURATIONS)],
            'active' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0', 'max:999'],
        ];
    }

    public function messages(): array
    {
        return ['code.regex' => __('Use the format SVC-000.')];
    }

    /**
     * @return array{code: string, name: string, description: string, requirements_text: string, fee_text: ?string, duration_minutes: int, active: bool, sort_order: int}
     */
    public function serviceData(): array
    {
        $v = $this->validated();

        return [
            'code' => (string) $v['code'],
            'name' => (string) $v['name'],
            'description' => (string) $v['description'],
            'requirements_text' => (string) $v['requirements_text'],
            'fee_text' => isset($v['fee_text']) && $v['fee_text'] !== '' ? (string) $v['fee_text'] : null,
            'duration_minutes' => (int) $v['duration_minutes'],
            // HTML forms omit an unticked checkbox, so absence means inactive.
            'active' => $this->boolean('active'),
            'sort_order' => (int) ($v['sort_order'] ?? 0),
        ];
    }
}
