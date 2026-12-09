<?php

namespace App\Http\Requests\Certificates;

use App\Models\CertificateRequest;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCertificateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', CertificateRequest::class) ?? false;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'certificate_type_id' => ['required', 'uuid', Rule::exists('certificate_types', 'id')->where('active', true)],
            'purpose' => ['required', 'string', 'min:5', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return ['certificate_type_id.exists' => __('Choose an available certificate type.')];
    }
}
