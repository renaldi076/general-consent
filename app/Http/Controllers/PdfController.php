<?php

namespace App\Http\Controllers;

use App\Models\ConsentForm;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfController extends Controller
{
    public function generate(ConsentForm $consentForm)
    {
        if ($consentForm->status !== 'completed') {
            return back()->with('error', 'Hanya form yang sudah selesai yang dapat dicetak PDF.');
        }

        $consentForm->load(['patient', 'familyMembers', 'signatories.signature']);

        $pdf = Pdf::loadView('pdf.consent-form', compact('consentForm'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("consent_form_{$consentForm->patient->nomor_rekam_medis}_{$consentForm->id}.pdf");
    }
}
