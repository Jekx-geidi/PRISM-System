<?php

namespace App\Http\Requests\Certificates;

use App\Enums\CertificateAction;
use App\Models\CertificateRequest;
use Illuminate\Auth\Access\Response;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class TransitionCertificateRequest extends FormRequest
{
    /**
     * Runs before validation so roles outside the queue get 404 for any request ID.
     */
    public function authorize(): Response
    {
        $request = $this->route('certificateRequest');

        return $request instanceof CertificateRequest ? Gate::inspect('review', $request) : Response::denyAsNotFound();
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $action = CertificateAction::tryFrom((string) $this->input('action'));

        return [
            'action' => ['required', Rule::enum(CertificateAction::class)],
            'version' => ['required', 'integer', 'min:1'],
            'reason' => [$action?->requiresReason() ? 'required' : 'nullable', 'string', 'min:5', 'max:500'],
        ];
    }

    public function action(): CertificateAction
    {
        return CertificateAction::from((string) $this->validated('action'));
    }
}
