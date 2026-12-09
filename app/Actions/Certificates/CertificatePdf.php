<?php

namespace App\Actions\Certificates;

use App\Models\CertificateRequest;
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * Renders the certificate PDF. The template is a pilot placeholder: official wording, signatures
 * and seal need barangay approval (DECISIONS.md) and are deliberately absent.
 */
class CertificatePdf
{
    public function render(CertificateRequest $request, string $serial, string $verifyUrl): string
    {
        $request->loadMissing(['type', 'resident']);

        return Pdf::loadView('pdf.certificate', [
            'request' => $request,
            'serial' => $serial,
            'verifyUrl' => $verifyUrl,
            'issuedOn' => now()->setTimezone((string) config('prism.display_timezone'))->format('F j, Y'),
        ])->setOption(['isRemoteEnabled' => false, 'isPhpEnabled' => false, 'isJavascriptEnabled' => false, 'isFontSubsettingEnabled' => true])
            ->setPaper('a4')
            ->output();
    }
}
