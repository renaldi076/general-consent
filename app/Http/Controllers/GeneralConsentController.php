<?php

namespace App\Http\Controllers;

use App\Models\ConsentForm;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class GeneralConsentController extends Controller
{
    public function create()
    {
        $userName = Auth::check() ? Auth::user()->name : '';
        return view('consent.form', compact('userName'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date|before:today',
            'nomor_rekam_medis' => 'required|alpha_num|between:6,20',
            'nik' => 'required|digits_between:10,20',
            'alamat_pasien' => 'required|string|max:500',
            'no_telepon_pasien' => 'required|digits_between:10,15',
            // Signatory
            'nama_penandatangan' => 'required|string|max:100',
            'tanggal_lahir_penandatangan' => 'required|date',
            'alamat_penandatangan' => 'required|string|max:255',
            'no_telepon_penandatangan' => 'required|digits_between:10,15',
            'hubungan_dengan_pasien' => 'required|string|max:50',
            // Consents
            'consent_treatment' => 'accepted',
            'consent_info_release' => 'accepted',
            'acknowledged_rights' => 'accepted',
            'consent_cost_info' => 'accepted',
            // Privacy
            'allow_visitor_access' => 'required|in:yes,no',
            // Signatures
            'signature_patient' => 'required|string',
            'signature_staff' => 'required|string',
            'nama_jelas_pasien' => 'required|string|max:100',
            'nama_jelas_petugas' => 'required|string|max:100',
        ], [
            'consent_treatment.accepted' => 'Persetujuan perawatan dan pengobatan harus dicentang.',
            'consent_info_release.accepted' => 'Persetujuan pelepasan informasi harus dicentang.',
            'acknowledged_rights.accepted' => 'Hak dan kewajiban harus disetujui.',
            'consent_cost_info.accepted' => 'Persetujuan informasi biaya harus dicentang.',
            'signature_patient.required' => 'Tanda tangan pasien/wali harus diisi.',
            'signature_staff.required' => 'Tanda tangan petugas RS harus diisi.',
            'nama_jelas_pasien.required' => 'Nama jelas pasien/wali harus diisi.',
            'nama_jelas_petugas.required' => 'Nama jelas petugas RS harus diisi.',
        ]);

        return DB::transaction(function () use ($request) {
            // Create or update patient
            $patient = Patient::updateOrCreate(
                ['nik' => $request->nik],
                [
                    'nama' => $request->nama_pasien,
                    'tanggal_lahir' => $request->tanggal_lahir,
                    'nomor_rekam_medis' => $request->nomor_rekam_medis,
                    'alamat' => $request->alamat_pasien,
                    'no_telepon' => $request->no_telepon_pasien,
                ]
            );

            // Create consent form
            $form = ConsentForm::create([
                'patient_id' => $patient->id,
                'created_by' => 1,
                'status' => 'completed',
                'consent_treatment' => true,
                'consent_treatment_at' => now(),
                'consent_info_release' => true,
                'acknowledged_rights' => true,
                'acknowledged_rights_at' => now(),
                'is_inpatient' => false,
                'allow_visitor_access' => $request->allow_visitor_access === 'yes',
                'restricted_visitor_names' => $request->restricted_visitor_names,
                'consent_cost_info' => true,
                'signed_at' => now(),
            ]);

            // Family members
            if ($request->has('family_members')) {
                foreach ($request->family_members as $member) {
                    if (!empty($member['nama'])) {
                        $form->familyMembers()->create([
                            'nama' => $member['nama'],
                            'hubungan' => $member['hubungan'] ?? '',
                        ]);
                    }
                }
            }

            // Store signatures
            $patientSigPath = $this->storeSignature($request->signature_patient, $form->id, 'patient');
            $staffSigPath = $this->storeSignature($request->signature_staff, $form->id, 'staff');

            // Create signatories
            $patientSignatory = $form->signatories()->create([
                'nama' => $request->nama_jelas_pasien,
                'tanggal_lahir' => $request->tanggal_lahir_penandatangan,
                'alamat' => $request->alamat_penandatangan,
                'no_telepon' => $request->no_telepon_penandatangan,
                'hubungan_dengan_pasien' => $request->hubungan_dengan_pasien,
            ]);

            $staffSignatory = $form->signatories()->create([
                'nama' => $request->nama_jelas_petugas,
            ]);

            // Store signature records
            $form->signatures()->create([
                'signatory_id' => $patientSignatory->id,
                'image_path' => $patientSigPath,
                'signed_at' => now(),
            ]);

            $form->signatures()->create([
                'signatory_id' => $staffSignatory->id,
                'image_path' => $staffSigPath,
                'signed_at' => now(),
            ]);

            return redirect()->route('consent.success', $form);
        });
    }

    public function success(ConsentForm $consentForm)
    {
        $consentForm->load(['patient', 'familyMembers', 'signatories.signature']);
        return view('consent.success', compact('consentForm'));
    }

    public function pdf(ConsentForm $consentForm)
    {
        $consentForm->load(['patient', 'familyMembers', 'signatories.signature']);

        $pdf = Pdf::loadView('pdf.consent-form', compact('consentForm'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("general_consent_{$consentForm->patient->nomor_rekam_medis}.pdf");
    }

    public function list()
    {
        $forms = ConsentForm::with('patient')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('consent.list', compact('forms'));
    }

    private function storeSignature(string $base64Image, int $formId, string $type): string
    {
        $image = str_replace('data:image/png;base64,', '', $base64Image);
        $image = str_replace(' ', '+', $image);
        $imageBinary = base64_decode($image);

        $filename = "signatures/{$formId}_{$type}_" . time() . '.png';
        Storage::disk('local')->put($filename, $imageBinary);

        return $filename;
    }
}
