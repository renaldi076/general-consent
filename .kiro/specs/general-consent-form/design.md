# Design Document: General Consent Form (Persetujuan Umum)

## Overview

This system digitizes the General Consent form (RM-064/RSG) for Rumah Sakit Tk.IV 03.07.04 Guntur, replacing the paper-based consent process with a modern web application. Built with Laravel 11, it provides a complete workflow for capturing patient consent across seven sections: treatment consent, information release, rights & obligations, inpatient information, privacy preferences, cost information, and digital signatures.

The application serves two primary user roles: hospital staff (administrators) who manage and create consent forms, and patients/guardians who review and sign them. It features a dashboard with statistics, PDF export matching the original form layout, digital signature capture, and full CRUD operations for patient data management.

## Architecture

```mermaid
graph TD
    subgraph Client["Client Layer"]
        UI[Tailwind CSS + Alpine.js UI]
        SIG[Signature Pad JS]
    end

    subgraph App["Laravel 11 Application"]
        RT[Routes - web.php]
        MW[Middleware - Auth, Role]
        CT[Controllers]
        SV[Services]
        MD[Eloquent Models]
        EV[Events & Listeners]
    end

    subgraph Storage["Data Layer"]
        DB[(MySQL Database)]
        FS[File Storage - Signatures/PDFs]
    end

    UI --> RT
    SIG --> RT
    RT --> MW
    MW --> CT
    CT --> SV
    SV --> MD
    MD --> DB
    SV --> FS
    CT --> EV
```

## Sequence Diagrams

### Consent Form Creation Flow

```mermaid
sequenceDiagram
    participant Staff as Hospital Staff
    participant App as Laravel App
    participant DB as Database
    participant PDF as PDF Generator

    Staff->>App: Create new consent form
    App->>DB: Lookup/Create patient record
    DB-->>App: Patient data
    App-->>Staff: Display form with patient info

    Staff->>App: Fill sections I-VI with patient
    App->>App: Validate all sections

    Staff->>App: Capture digital signatures
    App->>DB: Store consent form data
    App->>DB: Store signature images
    DB-->>App: Confirmation

    App->>PDF: Generate PDF (RM-064/RSG format)
    PDF-->>App: PDF file
    App-->>Staff: Display completed form + PDF download
```

### Patient Search Flow

```mermaid
sequenceDiagram
    participant Staff as Hospital Staff
    participant App as Laravel App
    participant DB as Database

    Staff->>App: Search by name/MRN/NIK
    App->>DB: Query patients with filters
    DB-->>App: Matching records
    App-->>Staff: Display results with pagination

    Staff->>App: Select patient
    App->>DB: Load patient + consent history
    DB-->>App: Patient details + forms
    App-->>Staff: Display patient profile
```

## Components and Interfaces

### Component 1: Patient Management

**Purpose**: CRUD operations for patient records with search and filter capabilities.

```php
interface PatientRepositoryInterface
{
    public function create(array $data): Patient;
    public function update(int $id, array $data): Patient;
    public function delete(int $id): bool;
    public function findById(int $id): ?Patient;
    public function findByMrn(string $mrn): ?Patient;
    public function findByNik(string $nik): ?Patient;
    public function search(string $query, array $filters = [], int $perPage = 15): LengthAwarePaginator;
}
```

**Responsibilities**:
- Store and retrieve patient identity data (nama, tanggal lahir, nomor rekam medis, NIK, alamat, no. telepon)
- Validate uniqueness of NIK and MRN
- Support fuzzy search across multiple fields
- Manage patient-consent form relationships

### Component 2: Consent Form Management

**Purpose**: Handle the complete consent form lifecycle across all seven sections.

```php
interface ConsentFormServiceInterface
{
    public function createForm(int $patientId, array $data): ConsentForm;
    public function updateSection(int $formId, string $section, array $data): ConsentForm;
    public function submitForm(int $formId, array $signatures): ConsentForm;
    public function getFormById(int $id): ?ConsentForm;
    public function getFormsByPatient(int $patientId): Collection;
    public function searchForms(array $filters, int $perPage = 15): LengthAwarePaginator;
    public function getDashboardStats(): array;
}
```

**Responsibilities**:
- Create and manage consent forms with all seven sections
- Validate section-specific rules (e.g., max 3 family members for info release)
- Track form status (draft, completed, archived)
- Generate dashboard statistics

### Component 3: Digital Signature Service

**Purpose**: Capture, store, and validate digital signatures.

```php
interface SignatureServiceInterface
{
    public function captureSignature(string $base64Image, int $formId, string $type): Signature;
    public function validateSignature(int $signatureId): bool;
    public function getSignatureImage(int $signatureId): string;
}
```

**Responsibilities**:
- Accept base64-encoded signature pad output
- Store signatures as image files on disk
- Associate signatures with consent forms (patient/guardian + staff)
- Validate that required signatures are present before form submission

### Component 4: PDF Export Service

**Purpose**: Generate PDF documents matching the official RM-064/RSG format.

```php
interface PdfExportServiceInterface
{
    public function generateConsentPdf(int $formId): string;
    public function streamPdf(int $formId): StreamedResponse;
    public function bulkExport(array $formIds): string;
}
```

**Responsibilities**:
- Render consent form data into the official hospital format
- Include digital signatures in PDF output
- Support streaming download and bulk export
- Match layout and content of physical RM-064/RSG form exactly

### Component 5: Admin Dashboard

**Purpose**: Provide overview statistics and management capabilities.

```php
interface DashboardServiceInterface
{
    public function getTotalForms(string $period = 'month'): int;
    public function getFormsByStatus(): array;
    public function getRecentForms(int $limit = 10): Collection;
    public function getPatientStats(): array;
    public function getFormTrend(string $period = '30days'): array;
}
```

**Responsibilities**:
- Aggregate consent form statistics
- Display recent activity
- Provide trend data for charts
- Summary counts by status and time period

## Data Models

### Patient Model

```php
// Migration
Schema::create('patients', function (Blueprint $table) {
    $table->id();
    $table->string('nama');
    $table->date('tanggal_lahir');
    $table->string('nomor_rekam_medis')->unique();
    $table->string('nik', 16)->unique();
    $table->text('alamat');
    $table->string('no_telepon', 20);
    $table->timestamps();
    $table->softDeletes();

    $table->index(['nama', 'nomor_rekam_medis', 'nik']);
});
```

**Validation Rules**:
- `nik`: exactly 16 digits, unique
- `nomor_rekam_medis`: unique, hospital format
- `tanggal_lahir`: valid date, not in the future
- `no_telepon`: valid Indonesian phone format

### ConsentForm Model

```php
Schema::create('consent_forms', function (Blueprint $table) {
    $table->id();
    $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
    $table->foreignId('created_by')->constrained('users');
    $table->enum('status', ['draft', 'completed', 'archived'])->default('draft');
    $table->enum('patient_type', ['rawat_jalan', 'rawat_inap']);

    // Section I: Persetujuan Perawatan
    $table->boolean('consent_treatment')->default(false);

    // Section II: Pelepasan Informasi
    $table->boolean('consent_info_release')->default(false);

    // Section III: Hak dan Kewajiban
    $table->boolean('acknowledged_rights')->default(false);
    $table->boolean('acknowledged_obligations')->default(false);

    // Section IV: Informasi Rawat Inap
    $table->boolean('is_inpatient')->default(false);
    $table->boolean('consent_inpatient_rules')->nullable();
    $table->boolean('consent_valuables_policy')->nullable();

    // Section V: Privasi
    $table->tinyInteger('max_companions')->default(1);
    $table->boolean('allow_visitor_access')->default(true);

    // Section VI: Informasi Biaya
    $table->boolean('consent_cost_info')->default(false);

    // Section VII: Tanda Tangan
    $table->timestamp('signed_at')->nullable();

    $table->timestamps();
    $table->softDeletes();
});
```

### Family Members (Information Release)

```php
Schema::create('consent_family_members', function (Blueprint $table) {
    $table->id();
    $table->foreignId('consent_form_id')->constrained()->cascadeOnDelete();
    $table->string('nama');
    $table->string('hubungan'); // relationship
    $table->timestamps();
});
```

**Validation Rules**:
- Maximum 3 family members per consent form
- `hubungan` required when `nama` is provided

### Restricted Visitors (Privacy Section)

```php
Schema::create('consent_restricted_visitors', function (Blueprint $table) {
    $table->id();
    $table->foreignId('consent_form_id')->constrained()->cascadeOnDelete();
    $table->string('nama');
    $table->string('alasan')->nullable(); // reason
    $table->timestamps();
});
```

### Signatory Model

```php
Schema::create('consent_signatories', function (Blueprint $table) {
    $table->id();
    $table->foreignId('consent_form_id')->constrained()->cascadeOnDelete();
    $table->enum('type', ['patient', 'guardian', 'staff']);
    $table->string('nama');
    $table->date('tanggal_lahir')->nullable();
    $table->text('alamat')->nullable();
    $table->string('no_telepon', 20)->nullable();
    $table->string('hubungan_dengan_pasien')->nullable(); // only for guardian
    $table->timestamps();
});
```

### Signatures Model

```php
Schema::create('signatures', function (Blueprint $table) {
    $table->id();
    $table->foreignId('consent_form_id')->constrained()->cascadeOnDelete();
    $table->foreignId('signatory_id')->constrained('consent_signatories')->cascadeOnDelete();
    $table->string('image_path');
    $table->timestamp('signed_at');
    $table->timestamps();
});
```

### User Model (Admin/Staff)

```php
Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('email')->unique();
    $table->string('password');
    $table->enum('role', ['admin', 'staff'])->default('staff');
    $table->rememberToken();
    $table->timestamps();
});
```

## Key Functions with Formal Specifications

### Function 1: createConsentForm()

```php
public function createConsentForm(int $patientId, array $data): ConsentForm
```

**Preconditions:**
- `$patientId` references an existing, non-deleted patient
- `$data['patient_type']` is either `'rawat_jalan'` or `'rawat_inap'`
- Authenticated user has role `admin` or `staff`

**Postconditions:**
- Returns a new `ConsentForm` with status `'draft'`
- `consent_form.patient_id === $patientId`
- `consent_form.created_by` equals authenticated user ID
- Form is persisted in database

### Function 2: submitConsentForm()

```php
public function submitForm(int $formId, array $signatures): ConsentForm
```

**Preconditions:**
- Form with `$formId` exists and has status `'draft'`
- `$signatures` contains at least 2 entries: one patient/guardian + one staff
- If patient age ≤ 18 and unmarried, signature type must be `'guardian'`
- All required sections (I, II, III, VI) have `consent = true`
- If `is_inpatient = true`, section IV must also be completed

**Postconditions:**
- Form status changes to `'completed'`
- `signed_at` is set to current timestamp
- All signatures are stored with valid image paths
- Signatory records are created with required fields
- Form cannot be modified after submission (immutable)

### Function 3: generateConsentPdf()

```php
public function generateConsentPdf(int $formId): string
```

**Preconditions:**
- Form with `$formId` exists and has status `'completed'`
- All required signatures are present and have valid image paths
- Patient data is complete

**Postconditions:**
- Returns file path to generated PDF
- PDF contains all seven sections matching RM-064/RSG format
- PDF includes rendered signature images
- PDF contains patient identity header
- File is stored in configured storage disk

### Function 4: searchPatients()

```php
public function search(string $query, array $filters = [], int $perPage = 15): LengthAwarePaginator
```

**Preconditions:**
- `$query` is a non-empty string (minimum 2 characters) OR `$filters` is non-empty
- `$perPage` is between 1 and 100

**Postconditions:**
- Returns paginated results matching query across nama, nomor_rekam_medis, or nik
- Results ordered by relevance (exact match first, then partial)
- Soft-deleted records are excluded
- Each result includes consent form count

## Algorithmic Pseudocode

### Consent Form Submission Algorithm

```php
/**
 * ALGORITHM: submitConsentForm
 * INPUT: formId (int), signatures (array of {type, base64Image, signatoryData})
 * OUTPUT: ConsentForm (completed)
 */
public function submitForm(int $formId, array $signatures): ConsentForm
{
    // ASSERT: form exists and is in draft status
    $form = ConsentForm::findOrFail($formId);
    abort_if($form->status !== 'draft', 422, 'Form already submitted');

    // ASSERT: all required consents are checked
    $this->validateRequiredConsents($form);

    // ASSERT: signature requirements met
    $this->validateSignatureRequirements($form, $signatures);

    return DB::transaction(function () use ($form, $signatures) {
        // Store each signature
        foreach ($signatures as $sigData) {
            // Create signatory record
            $signatory = $form->signatories()->create([
                'type' => $sigData['type'],
                'nama' => $sigData['nama'],
                'tanggal_lahir' => $sigData['tanggal_lahir'] ?? null,
                'alamat' => $sigData['alamat'] ?? null,
                'no_telepon' => $sigData['no_telepon'] ?? null,
                'hubungan_dengan_pasien' => $sigData['hubungan'] ?? null,
            ]);

            // Store signature image
            $path = $this->signatureService->captureSignature(
                $sigData['base64_image'],
                $form->id,
                $sigData['type']
            );

            $form->signatures()->create([
                'signatory_id' => $signatory->id,
                'image_path' => $path,
                'signed_at' => now(),
            ]);
        }

        // Update form status
        $form->update([
            'status' => 'completed',
            'signed_at' => now(),
        ]);

        return $form->fresh();
    });
}

private function validateRequiredConsents(ConsentForm $form): void
{
    $required = [
        'consent_treatment',
        'consent_info_release',
        'acknowledged_rights',
        'acknowledged_obligations',
        'consent_cost_info',
    ];

    foreach ($required as $field) {
        abort_if(!$form->{$field}, 422, "Section incomplete: {$field}");
    }

    // If inpatient, validate section IV
    if ($form->is_inpatient) {
        abort_if(!$form->consent_inpatient_rules, 422, 'Inpatient rules not acknowledged');
        abort_if(!$form->consent_valuables_policy, 422, 'Valuables policy not acknowledged');
    }
}

private function validateSignatureRequirements(ConsentForm $form, array $signatures): void
{
    $types = collect($signatures)->pluck('type');

    // Must have staff signature
    abort_if(!$types->contains('staff'), 422, 'Staff signature required');

    // Must have patient or guardian signature
    $hasPatientSig = $types->contains('patient') || $types->contains('guardian');
    abort_if(!$hasPatientSig, 422, 'Patient or guardian signature required');

    // If patient is minor (≤18 and unmarried), must be guardian
    $patient = $form->patient;
    $age = $patient->tanggal_lahir->age;

    if ($age <= 18) {
        abort_if(!$types->contains('guardian'), 422, 'Guardian signature required for minor patients');
    }
}
```

### Family Member Management Algorithm

```php
/**
 * ALGORITHM: updateFamilyMembers
 * INPUT: formId (int), members (array, max 3)
 * OUTPUT: Collection of ConsentFamilyMember
 * 
 * PRECONDITION: form exists, members.count <= 3
 * POSTCONDITION: exactly the provided members exist for this form
 */
public function updateFamilyMembers(int $formId, array $members): Collection
{
    abort_if(count($members) > 3, 422, 'Maximum 3 family members allowed');

    $form = ConsentForm::findOrFail($formId);
    abort_if($form->status !== 'draft', 422, 'Cannot modify completed form');

    return DB::transaction(function () use ($form, $members) {
        // Remove existing members
        $form->familyMembers()->delete();

        // Create new members
        $created = collect();
        foreach ($members as $member) {
            $created->push($form->familyMembers()->create([
                'nama' => $member['nama'],
                'hubungan' => $member['hubungan'],
            ]));
        }

        return $created;
    });
}
```

## Example Usage

```php
// Example 1: Create a new consent form for an outpatient
$patient = Patient::findByNik('3201234567890001');
$form = $consentService->createForm($patient->id, [
    'patient_type' => 'rawat_jalan',
]);

// Example 2: Fill in Section II - designate family members
$consentService->updateFamilyMembers($form->id, [
    ['nama' => 'Siti Aminah', 'hubungan' => 'Istri'],
    ['nama' => 'Ahmad Fauzi', 'hubungan' => 'Anak'],
]);

// Example 3: Fill in Section V - privacy preferences
$form->update([
    'max_companions' => 1,
    'allow_visitor_access' => true,
]);

// Add restricted visitor
$form->restrictedVisitors()->create([
    'nama' => 'Budi Santoso',
    'alasan' => 'Tidak dikenal',
]);

// Example 4: Submit form with signatures
$consentService->submitForm($form->id, [
    [
        'type' => 'patient',
        'nama' => 'Andi Pratama',
        'tanggal_lahir' => '1985-03-15',
        'alamat' => 'Jl. Merdeka No. 10, Garut',
        'no_telepon' => '081234567890',
        'hubungan' => null,
        'base64_image' => 'data:image/png;base64,iVBOR...',
    ],
    [
        'type' => 'staff',
        'nama' => 'Dr. Rina Sari',
        'tanggal_lahir' => null,
        'alamat' => null,
        'no_telepon' => null,
        'hubungan' => null,
        'base64_image' => 'data:image/png;base64,iVBOR...',
    ],
]);

// Example 5: Generate PDF
$pdfPath = $pdfService->generateConsentPdf($form->id);

// Example 6: Dashboard stats
$stats = $dashboardService->getTotalForms('month'); // 156
$trend = $dashboardService->getFormTrend('30days');
```

## Correctness Properties

### Property 1: Form Completeness
∀ form ∈ CompletedForms: all required sections have consent=true AND at least 2 valid signatures exist (patient/guardian + staff)

### Property 2: Minor Patient Guardian Rule
∀ form ∈ CompletedForms: if form.patient.age ≤ 18 ∧ patient is unmarried → form.signatures must contain type='guardian'

### Property 3: Family Member Limit
∀ form ∈ ConsentForms: form.familyMembers.count ≤ 3

### Property 4: Form Immutability
∀ form ∈ CompletedForms: no field modifications are permitted after status='completed'

### Property 5: Inpatient Section Requirement
∀ form ∈ CompletedForms: form.is_inpatient=true → form.consent_inpatient_rules=true ∧ form.consent_valuables_policy=true

### Property 6: NIK Uniqueness
∀ p1, p2 ∈ Patients: p1.id ≠ p2.id → p1.nik ≠ p2.nik

### Property 7: Signature Integrity
∀ sig ∈ Signatures: sig.image_path points to a valid file on storage

### Property 8: PDF Completeness
∀ pdf generated from form: pdf contains all 7 sections + patient identity header + all signature images

## Error Handling

### Error Scenario 1: Incomplete Form Submission

**Condition**: Staff attempts to submit form without all required consents checked
**Response**: Return 422 with specific message indicating which section is incomplete
**Recovery**: Redirect back to form with incomplete sections highlighted

### Error Scenario 2: Invalid Patient NIK

**Condition**: NIK is not exactly 16 digits or already exists for another patient
**Response**: Validation error on patient creation/update form
**Recovery**: Display error message, allow correction

### Error Scenario 3: Signature Capture Failure

**Condition**: Base64 image data is corrupted or too large (>2MB)
**Response**: Return 422 with signature validation error
**Recovery**: Clear signature pad, prompt user to re-sign

### Error Scenario 4: PDF Generation Failure

**Condition**: Missing data or signature files when generating PDF
**Response**: Log error, return 500 with user-friendly message
**Recovery**: Queue retry, notify admin; allow manual PDF regeneration

### Error Scenario 5: Concurrent Form Edit

**Condition**: Two staff members editing the same draft form
**Response**: Use optimistic locking (updated_at check), return 409 on conflict
**Recovery**: Reload latest version, show diff to user

## Testing Strategy

### Unit Testing Approach

- Test each service method in isolation with mocked repositories
- Test validation rules for all form sections
- Test guardian requirement logic with various patient ages
- Test family member limit enforcement
- Coverage goal: 90% for service and model layers

### Property-Based Testing Approach

**Property Test Library**: Pest PHP with custom generators

- Generate random valid/invalid form data to test submission validation
- Generate patient ages to verify guardian signature requirement boundary (age ≤ 18)
- Generate random family member counts to verify max-3 constraint
- Generate various NIK formats to test 16-digit validation

### Integration Testing Approach

- Test complete form creation → submission → PDF generation flow
- Test search functionality with various query patterns
- Test concurrent access scenarios
- Test file storage for signatures and PDFs
- Browser testing with Laravel Dusk for signature pad interaction

## Performance Considerations

- **Database Indexing**: Composite index on patients (nama, nomor_rekam_medis, nik) for search
- **Eager Loading**: Load relationships (familyMembers, signatures, signatories) when displaying forms
- **PDF Caching**: Cache generated PDFs; invalidate only if form is somehow corrected (admin override)
- **Pagination**: All list views paginated (15 items default)
- **Image Optimization**: Compress signature images before storage (max 200KB per signature)

## Security Considerations

- **Authentication**: Laravel Breeze/Fortify for admin/staff login
- **Authorization**: Role-based access (admin can manage users, staff can manage forms)
- **Input Sanitization**: All user input validated via Form Requests
- **XSS Prevention**: Blade templating auto-escapes output
- **CSRF Protection**: Laravel's built-in CSRF tokens on all forms
- **Signature Storage**: Stored outside public directory, served through authenticated controller
- **Audit Trail**: Log all form submissions and status changes
- **Session Security**: Secure cookies, session timeout after 30 minutes of inactivity

## Dependencies

| Package | Purpose |
|---------|---------|
| Laravel 11.x | Application framework |
| Tailwind CSS 3.x | UI styling |
| Alpine.js 3.x | Interactive UI components |
| signature_pad (npm) | Digital signature capture |
| barryvdh/laravel-dompdf | PDF generation |
| Laravel Breeze | Authentication scaffolding |
| Pest PHP | Testing framework |
| spatie/laravel-permission | Role management (optional, or use simple enum) |
