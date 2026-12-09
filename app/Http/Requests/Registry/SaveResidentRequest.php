<?php

namespace App\Http\Requests\Registry;

use App\Models\Household;
use App\Models\Resident;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Validator;

/**
 * Create or update a registry record. Household is chosen by its reference, never by raw ID.
 */
class SaveResidentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $resident = $this->route('resident');

        return $resident instanceof Resident
            ? (bool) $this->user()?->can('update', $resident)
            : (bool) $this->user()?->can('create', Resident::class);
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('household_reference'))) {
            $this->merge(['household_reference' => Str::upper(trim($this->input('household_reference'))) ?: null]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'given_name' => ['required', 'string', 'max:100'],
            'family_name' => ['required', 'string', 'max:100'],
            'birth_date' => ['nullable', 'date', 'before:today', 'after:1900-01-01'],
            'household_reference' => ['nullable', 'string', 'max:20'],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                $reference = $this->input('household_reference');
                if (is_string($reference) && ! Household::query()->where('reference', $reference)->exists()) {
                    $validator->errors()->add('household_reference', __('No household with that reference.'));
                }
            },
        ];
    }

    public function householdId(): ?string
    {
        $reference = $this->validated('household_reference');

        return is_string($reference)
            ? Household::query()->where('reference', $reference)->value('id')
            : null;
    }
}
