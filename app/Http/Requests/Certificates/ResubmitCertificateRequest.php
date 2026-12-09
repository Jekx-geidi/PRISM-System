<?php

namespace App\Http\Requests\Certificates;

use App\Models\CertificateRequest;
use Illuminate\Auth\Access\Response;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class ResubmitCertificateRequest extends FormRequest
{
    /**
     * Runs before validation so another resident's request returns 404, not 422.
     */
    public function authorize(): Response
    {
        $request = $this->route('certificateRequest');

        return $request instanceof CertificateRequest ? Gate::inspect('viewOwn', $request) : Response::denyAsNotFound();
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'purpose' => ['required', 'string', 'min:5', 'max:500'],
            'version' => ['required', 'integer', 'min:1'],
        ];
    }
}
