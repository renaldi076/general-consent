<?php

namespace App\Http\Controllers;

use App\Models\ConsentForm;
use App\Models\Patient;
use App\Models\ConsentFamilyMember;
use App\Models\ConsentSignatory;
use App\Models\Signature;
use App\Models\AuditTrail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;

class ConsentFormController extends Controller
{
    public function index(Request $request)
    {
        $query = ConsentForm::with('patient')->orderBy('created_at', 'desc');

        if ($request->filled('search') && strlen($request->search) >= 3) {
            $search = $request->search;
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nomor_rekam_medis', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $forms = $query->paginate(10)->withQueryString();

        return view('consent-forms.index', compact('forms'));
    }

    public function create()
    {
        return view('consent-forms.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date|before:today',
            'nomor_rekam_medis' => 'required|alpha_num|between:6,20',
            'nik' => 'required|digits:16',
            'alamat' => 'required|string|max:500',
            'no_telepon' => 'required|regex:/^08[0-9]{8,11}$/',
        ]);

        return DB::transaction(function () use ($request) {
            // Find or create patient
            $patient = Patient::updateOrCreate(
                ['nik' => $request->nik],
                [
                    'nama' => $request->nama,
                    'tanggal_lahir' => $request->tanggal_lahir,
                    'nomor_rekam_medis' => $request->nomor_rekam_medis,
                    'alamat' => $request->alamat,
                    'no_telepon' => $request->no_telepon,
                ]
            );

            $form = ConsentForm::create([
                'patient_id' => $patient->id,
                'created_by' => Auth::id(),
                'status' => 'draft',
            ]);

            AuditTrail::create([
                'user_id' => Auth::id(),
                'consent_form_id' => $form->id,
                'action' => 'created',
                'metadata' => ['patient_id' => $patient->id],
            ]);

            return redirect()->route('consent-forms.edit', $form)
                ->with('success', 'Form consent berhasil dibuat. Silakan lengkapi semua bagian.');
        });
    }

    public function show(ConsentForm $consentForm)
    {
        $consentForm->load(['patient', 'familyMembers', 'signatories.signature']);

        return view('consent-forms.show', compact('consentForm'));
    }

    public function edit(ConsentForm $consentForm)
    {
        if ($consentForm->status !== 'draft') {
            return redirect()->route('consent-forms.show', $consentForm)
                ->with('error', 'Form yang sudah selesai tidak dapat diedit.');
        }

        return redirect()->route('dashboard.consent-forms.edit', $consentForm);
    }

    public function update(Request $request, ConsentForm $consentForm)
    {
        if ($consentForm->status !== 'draft') {
            return back()->with('error', 'Form yang sudah selesai tidak dapat diedit.');
        }

        $section = $request->input('section');

        switch ($section) {
            case 'treatment':
                $consentForm->update([
                    'consent_treatment' => $request->boolean('consent_treatment'),
                    'consent_treatment_at' => $request->boolean('consent_treatment') ? Carbon::now('Asia/Jakarta') : null,
                ]);
                break;

            case 'info_release':
                $consentForm->update(['consent_info_release' => $request->boolean('consent_info_release')]);

                // Update family members
                $consentForm->familyMembers()->delete();
                if ($request->has('family_members')) {
                    foreach ($request->family_members as $member) {
                        if (!empty($member['nama'])) {
                            $consentForm->familyMembers()->create([
                                'nama' => $member['nama'],
                                'hubungan' => $member['hubungan'],
                            ]);
                        }
                    }
                }
                break;

            case 'rights':
                $consentForm->update([
                    'acknowledged_rights' => $request->boolean('acknowledged_rights'),
                    'acknowledged_rights_at' => $request->boolean('acknowledged_rights') ? Carbon::now('Asia/Jakarta') : null,
                ]);
                break;

            case 'inpatient':
                $data = [
                    'is_inpatient' => $request->boolean('is_inpatient'),
                ];
                if ($request->boolean('is_inpatient')) {
                    $data['room_class'] = $request->room_class;
                    $data['treating_doctor'] = $request->treating_doctor;
                    $data['admission_date'] = $request->admission_date;
                }
                $consentForm->update($data);
                break;

            case 'privacy':
                $consentForm->update([
                    'allow_visitor_access' => $request->boolean('allow_visitor_access'),
                    'restricted_visitor_names' => $request->restricted_visitor_names,
                ]);
                break;

            case 'cost':
                $consentForm->update([
                    'consent_cost_info' => $request->boolean('consent_cost_info'),
                ]);
                break;
        }

        AuditTrail::create([
            'user_id' => Auth::id(),
            'consent_form_id' => $consentForm->id,
            'action' => 'updated',
            'metadata' => ['section' => $section],
        ]);

        return back()->with('success', 'Bagian berhasil disimpan.');
    }

    public function submit(Request $request, ConsentForm $consentForm)
    {
        if ($consentForm->status !== 'draft') {
            return back()->with('error', 'Form sudah disubmit sebelumnya.');
        }

        // Validate required consents
        $errors = [];
        if (!$consentForm->consent_treatment) $errors[] = 'Persetujuan perawatan belum dicentang.';
        if (!$consentForm->consent_info_release) $errors[] = 'Persetujuan pelepasan informasi belum dicentang.';
        if (!$consentForm->acknowledged_rights) $errors[] = 'Hak dan kewajiban belum diakui.';
        if (!$consentForm->consent_cost_info) $errors[] = 'Persetujuan informasi biaya belum dicentang.';

        if ($consentForm->is_inpatient) {
            if (!$consentForm->room_class) $errors[] = 'Kelas kamar belum dipilih.';
            if (!$consentForm->treating_doctor) $errors[] = 'Dokter yang merawat belum diisi.';
            if (!$consentForm->admission_date) $errors[] = 'Tanggal masuk belum diisi.';
        }

        if (!empty($errors)) {
            return back()->with('error', implode(' ', $errors));
        }

        // Validate and store signatures
        $request->validate([
            'patient_signature' => 'required|string',
            'patient_nama_jelas' => 'required|string|max:100',
            'staff_signature' => 'required|string',
            'staff_nama_jelas' => 'required|string|max:100',
        ]);

        return DB::transaction(function () use ($request, $consentForm) {
            // Store patient/guardian signature
            $patientSignatory = $consentForm->signatories()->create([
                'nama' => $request->patient_nama_jelas,
            ]);

            $patientSigPath = $this->storeSignature($request->patient_signature, $consentForm->id, 'patient');
            $consentForm->signatures()->create([
                'signatory_id' => $patientSignatory->id,
                'image_path' => $patientSigPath,
                'signed_at' => Carbon::now('Asia/Jakarta'),
            ]);

            // Store staff signature
            $staffSignatory = $consentForm->signatories()->create([
                'nama' => $request->staff_nama_jelas,
            ]);

            $staffSigPath = $this->storeSignature($request->staff_signature, $consentForm->id, 'staff');
            $consentForm->signatures()->create([
                'signatory_id' => $staffSignatory->id,
                'image_path' => $staffSigPath,
                'signed_at' => Carbon::now('Asia/Jakarta'),
            ]);

            // Update form status
            $consentForm->update([
                'status' => 'completed',
                'signed_at' => Carbon::now('Asia/Jakarta'),
            ]);

            AuditTrail::create([
                'user_id' => Auth::id(),
                'consent_form_id' => $consentForm->id,
                'action' => 'submitted',
            ]);

            return redirect()->route('consent-forms.show', $consentForm)
                ->with('success', 'Form consent berhasil diselesaikan.');
        });
    }

    public function void(Request $request, ConsentForm $consentForm)
    {
        $request->validate(['void_reason' => 'required|string|max:255']);

        $consentForm->update([
            'status' => 'voided',
            'voided_by' => Auth::id(),
            'voided_at' => Carbon::now('Asia/Jakarta'),
            'void_reason' => $request->void_reason,
        ]);

        AuditTrail::create([
            'user_id' => Auth::id(),
            'consent_form_id' => $consentForm->id,
            'action' => 'voided',
            'metadata' => ['reason' => $request->void_reason],
        ]);

        return redirect()->route('consent-forms.index')
            ->with('success', 'Form consent telah dibatalkan.');
    }

    public function destroy(ConsentForm $consentForm)
    {
        if ($consentForm->status !== 'draft') {
            return back()->with('error', 'Hanya form draft yang dapat dihapus.');
        }

        $consentForm->delete();

        return redirect()->route('consent-forms.index')
            ->with('success', 'Draft form berhasil dihapus.');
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
