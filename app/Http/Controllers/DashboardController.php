<?php

namespace App\Http\Controllers;

use App\Models\ConsentForm;
use App\Models\Patient;
use App\Models\User;
use App\Models\AuditTrail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardController extends Controller
{
    public function index()
    {
        $counts = DB::selectOne('
            SELECT 
                COUNT(*) as total_forms,
                SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) as completed_forms
            FROM consent_forms
        ');
        $totalForms = $counts->total_forms;
        $completedForms = $counts->completed_forms;
        $totalPatients = Patient::count();
        $totalUsers = User::count();

        $recentForms = ConsentForm::with('patient')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'totalForms',
            'completedForms',
            'totalPatients',
            'totalUsers',
            'recentForms'
        ));
    }

    public function consentForms(Request $request)
    {
        $query = ConsentForm::with('patient')->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nomor_rekam_medis', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        $forms = $query->paginate(10)->withQueryString();

        return view('dashboard.consent-forms', compact('forms'));
    }

    public function showConsentForm(ConsentForm $consentForm)
    {
        $consentForm->load(['patient', 'familyMembers', 'signatories.signature']);
        return view('dashboard.consent-form-detail', compact('consentForm'));
    }

    public function editConsentForm(ConsentForm $consentForm)
    {
        $consentForm->load(['patient', 'familyMembers', 'signatories.signature']);
        return view('dashboard.consent-form-edit', compact('consentForm'));
    }

    public function updateConsentForm(Request $request, ConsentForm $consentForm)
    {
        $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date|before:today',
            'nomor_rekam_medis' => 'required|alpha_num|between:6,20',
            'nik' => 'required|digits:16',
            'alamat_pasien' => 'required|string|max:500',
            'no_telepon_pasien' => 'required|regex:/^08[0-9]{8,11}$/',
            'nama_penandatangan' => 'required|string|max:100',
            'tanggal_lahir_penandatangan' => 'required|date|before:today',
            'alamat_penandatangan' => 'required|string|max:255',
            'no_telepon_penandatangan' => 'required|regex:/^08[0-9]{8,11}$/',
            'hubungan_dengan_pasien' => 'required|string|max:50',
            'allow_visitor_access' => 'required|in:yes,no',
            'restricted_visitor_names' => 'nullable|string|max:500',
            'family_members' => 'nullable|array|max:3',
            'family_members.*.nama' => 'nullable|string|max:100',
            'family_members.*.hubungan' => 'nullable|string|max:50',
            'tanggal_ttd' => 'nullable|date',
            'jam_ttd' => 'nullable',
            'nama_jelas_pasien' => 'required|string|max:100',
            'nama_jelas_petugas' => 'required|string|max:100',
        ], [
            'nik.digits' => 'NIK harus 16 digit.',
            'no_telepon_pasien.regex' => 'No. Telepon harus diawali 08 dan 10-13 digit.',
            'no_telepon_penandatangan.regex' => 'No. Telepon harus diawali 08 dan 10-13 digit.',
        ]);

        DB::transaction(function () use ($request, $consentForm) {
            // Update patient data
            $consentForm->patient->update([
                'nama' => $request->nama_pasien,
                'tanggal_lahir' => $request->tanggal_lahir,
                'nomor_rekam_medis' => $request->nomor_rekam_medis,
                'nik' => $request->nik,
                'alamat' => $request->alamat_pasien,
                'no_telepon' => $request->no_telepon_pasien,
            ]);

            // Update consent form data
            $consentForm->update([
                'consent_treatment' => $request->boolean('consent_treatment'),
                'consent_info_release' => $request->boolean('consent_info_release'),
                'acknowledged_rights' => $request->boolean('acknowledged_rights'),
                'consent_cost_info' => $request->boolean('consent_cost_info'),
                'allow_visitor_access' => $request->allow_visitor_access === 'yes',
                'restricted_visitor_names' => $request->restricted_visitor_names,
                'status' => 'completed',
            ]);

            // Update signatories
            $patientSignatory = $consentForm->signatories()->where('role', 'patient_representative')->first();
            if ($patientSignatory) {
                $signatoryData = [
                    'nama' => $request->nama_jelas_pasien,
                    'tanggal_lahir' => $request->tanggal_lahir_penandatangan,
                    'alamat' => $request->alamat_penandatangan,
                    'no_telepon' => $request->no_telepon_penandatangan,
                    'hubungan_dengan_pasien' => $request->hubungan_dengan_pasien,
                    'tanggal_ttd' => $request->tanggal_ttd,
                    'jam_ttd' => $request->jam_ttd,
                ];
                if ($request->filled('signature_patient')) {
                    $signatureImage = $request->signature_patient;
                    $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $signatureImage));
                    $signaturePath = 'signatures/' . $consentForm->id . '_patient_' . time() . '.png';
                    \Storage::disk('public')->put($signaturePath, $imageData);
                    if ($patientSignatory->signature) {
                        \Storage::disk('public')->delete($patientSignatory->signature->image_path);
                        $patientSignatory->signature->update(['image_path' => $signaturePath]);
                    } else {
                        $patientSignatory->signature()->create(['image_path' => $signaturePath]);
                    }
                }
                $patientSignatory->update($signatoryData);
            }

            $staffSignatory = $consentForm->signatories()->where('role', 'hospital_staff')->first();
            if ($staffSignatory) {
                $staffData = [
                    'nama' => $request->nama_jelas_petugas,
                    'tanggal_ttd' => $request->input('tanggal_ttd'),
                    'jam_ttd' => $request->input('jam_ttd'),
                ];
                if ($request->filled('signature_staff')) {
                    $signatureImage = $request->signature_staff;
                    $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $signatureImage));
                    $signaturePath = 'signatures/' . $consentForm->id . '_staff_' . time() . '.png';
                    \Storage::disk('public')->put($signaturePath, $imageData);
                    if ($staffSignatory->signature) {
                        \Storage::disk('public')->delete($staffSignatory->signature->image_path);
                        $staffSignatory->signature->update(['image_path' => $signaturePath]);
                    } else {
                        $staffSignatory->signature()->create(['image_path' => $signaturePath]);
                    }
                }
                $staffSignatory->update($staffData);
            }

            // Update family members
            $consentForm->familyMembers()->delete();
            if ($request->has('family_members')) {
                foreach ($request->family_members as $member) {
                    if (!empty($member['nama'])) {
                        $consentForm->familyMembers()->create([
                            'nama' => $member['nama'],
                            'hubungan' => $member['hubungan'] ?? '',
                        ]);
                    }
                }
            }

            // Audit trail
            AuditTrail::create([
                'user_id' => Auth::id(),
                'consent_form_id' => $consentForm->id,
                'action' => 'updated',
                'metadata' => ['source' => 'dashboard_edit'],
            ]);
        });

        return redirect()->route('dashboard.consent-forms.show', $consentForm)
            ->with('success', 'Data General Consent berhasil diperbarui.');
    }

    public function destroyConsentForm(ConsentForm $consentForm)
    {
        $consentForm->delete();

        AuditTrail::create([
            'user_id' => Auth::id(),
            'consent_form_id' => null,
            'action' => 'deleted',
            'metadata' => ['consent_form_id' => $consentForm->id],
        ]);

        return redirect()->route('dashboard.consent-forms')
            ->with('success', 'Data General Consent berhasil dihapus.');
    }

    public function downloadPdf(ConsentForm $consentForm)
    {
        $consentForm->load(['patient', 'familyMembers', 'signatories.signature']);

        $pdf = Pdf::loadView('pdf.consent-form', compact('consentForm'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("general_consent_{$consentForm->patient->nomor_rekam_medis}.pdf");
    }
}
