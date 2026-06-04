# Implementation Plan: General Consent Form (Persetujuan Umum)

## Overview

This implementation plan covers building the complete General Consent web application using Laravel 11, Tailwind CSS, and Alpine.js. Tasks are ordered to establish foundational infrastructure first, then build features incrementally with proper wiring between components.

## Tasks

- [ ] 1. Project setup and configuration
  - [ ] 1.1 Initialize Laravel 11 project with required dependencies
    - Create new Laravel 11 project
    - Install and configure Tailwind CSS 3.x with PostCSS
    - Install Alpine.js 3.x
    - Install signature_pad npm package
    - Install barryvdh/laravel-dompdf via Composer
    - Install Pest PHP testing framework
    - Configure `.env` for MySQL database connection
    - _Requirements: 12.1, 12.4_

  - [ ] 1.2 Set up authentication with Laravel Breeze
    - Install and configure Laravel Breeze with Blade stack
    - Customize login view with Tailwind styling
    - Configure session timeout to 15 minutes of inactivity
    - Implement account lockout after 5 failed login attempts (15-minute lockout)
    - Add password minimum length validation (8 characters)
    - Display generic error message on invalid credentials
    - _Requirements: 13.1, 13.2, 13.3, 13.4, 13.5, 13.6_

  - [ ] 1.3 Create base layout and navigation components
    - Create app layout with sidebar navigation using Tailwind
    - Add responsive design supporting minimum 1024px width
    - Create reusable Blade components for notifications (success auto-dismiss 5s, error persistent)
    - Create consistent color scheme and typography
    - _Requirements: 12.1, 12.4, 12.5, 12.6_

- [ ] 2. Database migrations and models
  - [ ] 2.1 Create database migrations for all tables
    - Create `patients` migration with fields: nama, tanggal_lahir, nomor_rekam_medis (unique), nik (unique, 16 chars), alamat, no_telepon, soft deletes, timestamps
    - Create `consent_forms` migration with all section fields, status enum (draft/completed/voided), patient_type enum, foreign keys to patients and users, soft deletes
    - Create `consent_family_members` migration with nama, hubungan, foreign key to consent_forms
    - Create `consent_restricted_visitors` migration with nama, alasan, foreign key to consent_forms
    - Create `consent_signatories` migration with type enum, nama, tanggal_lahir, alamat, no_telepon, hubungan_dengan_pasien
    - Create `signatures` migration with image_path, signed_at, foreign keys to consent_forms and signatories
    - Create `audit_trails` migration with action, user_id, consent_form_id, metadata (JSON), timestamps
    - Add composite index on patients (nama, nomor_rekam_medis, nik) for search performance
    - _Requirements: 14.1, 14.2, 14.5, 14.6_

  - [ ] 2.2 Create Eloquent models with relationships and validation
    - Create `Patient` model with fillable fields, soft deletes, relationships (hasMany consentForms), age accessor computed from tanggal_lahir
    - Create `ConsentForm` model with fillable fields, soft deletes, relationships (belongsTo patient/user, hasMany familyMembers/restrictedVisitors/signatories/signatures), status casting
    - Create `ConsentFamilyMember` model with relationship to consent form
    - Create `ConsentRestrictedVisitor` model with relationship to consent form
    - Create `ConsentSignatory` model with relationship to consent form and signature
    - Create `Signature` model with relationship to consent form and signatory
    - Create `AuditTrail` model for tracking actions
    - _Requirements: 14.1, 14.3, 14.5_

  - [ ]* 2.3 Write unit tests for model relationships and accessors
    - Test Patient age accessor calculation
    - Test ConsentForm status transitions
    - Test family member count constraint
    - Test soft delete behavior
    - _Requirements: 14.1, 14.7_

- [ ] 3. Checkpoint - Database foundation
  - Ensure all migrations run successfully, models are properly configured, and tests pass. Ask the user if questions arise.

- [ ] 4. Core services and validation
  - [ ] 4.1 Create Form Request classes for validation
    - Create `StorePatientRequest` with rules: nama (required, max:255), tanggal_lahir (required, date, before:today), nomor_rekam_medis (required, alpha_num, between:6,20, unique), nik (required, digits:16, unique), alamat (max:500), no_telepon (regex for 08xxxxxxxxx, 10-13 digits)
    - Create `StoreConsentFormRequest` with section-specific validation
    - Create `UpdateSignatoryRequest` with rules: nama (required, max:100), tanggal_lahir (required), alamat (required, max:255), no_telepon (required, digits_between:10,15), hubungan (required_if signatory is not patient)
    - Create `StoreFamilyMemberRequest` with max 3 members validation
    - _Requirements: 1.1, 1.2, 1.3, 1.6, 2.1, 2.4, 2.5, 4.2, 4.3_

  - [ ] 4.2 Implement ConsentFormService
    - Implement `createForm()` method: create draft form linked to patient and authenticated user
    - Implement `updateSection()` method: update individual section data with validation
    - Implement `submitForm()` method: validate all required consents, store signatures, change status to completed, record timestamp
    - Implement `voidForm()` method: mark as voided, record voiding user and timestamp, retain original data
    - Implement `deleteDraft()` method: soft delete only draft forms created by the user
    - Implement validation for guardian requirement (patient age ≤ 18)
    - Implement inpatient section conditional validation
    - _Requirements: 3.4, 9.4, 9.5, 14.3, 14.7_

  - [ ] 4.3 Implement PatientService with search
    - Implement CRUD operations for patient records
    - Implement search method: partial match on nama, nomor_rekam_medis, NIK with minimum 3 character query
    - Return paginated results (10 per page) sorted by relevance
    - Exclude soft-deleted records from search results
    - _Requirements: 10.1, 10.2, 10.6_

  - [ ] 4.4 Implement SignatureService
    - Implement `captureSignature()`: decode base64 PNG, validate minimum content (not empty canvas), compress to max 200KB, store outside public directory
    - Implement `validateSignature()`: check file exists and is valid PNG
    - Implement `getSignatureImage()`: serve through authenticated route
    - Implement clear/redo functionality support
    - _Requirements: 9.1, 9.2, 9.6, 9.7, 9.8_

  - [ ] 4.5 Implement AuditTrailService
    - Log create, update, submit, void, and delete actions
    - Record user ID, consent form ID, action type, and timestamp
    - Store metadata as JSON for additional context
    - _Requirements: 14.5_

  - [ ]* 4.6 Write property test for form completeness validation
    - **Property 1: Form Completeness** - All completed forms must have all required consents checked and at least 2 valid signatures
    - **Validates: Requirements 3.3, 5.4, 8.3, 9.5**

  - [ ]* 4.7 Write property test for minor patient guardian rule
    - **Property 2: Minor Patient Guardian Rule** - If patient age ≤ 18, signatures must contain type='guardian'
    - **Validates: Requirements 2.3, 9.3**

  - [ ]* 4.8 Write property test for family member limit
    - **Property 3: Family Member Limit** - No consent form can have more than 3 family members
    - **Validates: Requirements 4.2, 4.5**

- [ ] 5. Checkpoint - Services and validation
  - Ensure all services work correctly, validation rules are properly enforced, and tests pass. Ask the user if questions arise.

- [ ] 6. Controllers and routes
  - [ ] 6.1 Create ConsentFormController with all CRUD actions
    - Implement `index()`: list forms with pagination (10 per page), search, and status filter
    - Implement `create()`: show step 1 of multi-step form (patient identity)
    - Implement `store()`: create new draft consent form
    - Implement `show()`: display full consent form details with all sections
    - Implement `edit()`: load form in multi-step editor for draft forms only
    - Implement `update()`: save section data (supports partial saves)
    - Implement `submit()`: finalize form with signatures, change to completed
    - Implement `void()`: void a completed form with reason
    - Implement `destroy()`: soft delete draft forms only
    - _Requirements: 10.1, 10.3, 10.4, 10.5, 14.3, 14.7_

  - [ ] 6.2 Create DashboardController
    - Implement `index()`: display total forms, forms by status, recent forms (10), patient stats
    - Implement search endpoint with 3-character minimum query
    - Display error message when data fails to load with retry option
    - _Requirements: 10.1, 10.2, 10.6, 10.7_

  - [ ] 6.3 Create PdfController for PDF generation
    - Implement `generate()`: validate form is completed, generate PDF via DomPDF
    - Implement `download()`: stream PDF for download
    - Reject export if form is incomplete with specific error message
    - Ensure PDF available within 10 seconds of request
    - _Requirements: 11.1, 11.2, 11.3, 11.4, 11.5_

  - [ ] 6.4 Define all routes in web.php
    - Auth routes (login, logout)
    - Dashboard route (GET /)
    - Consent form resource routes with additional submit/void/pdf actions
    - Signature serving route (authenticated)
    - Apply auth middleware to all consent form routes
    - _Requirements: 13.1, 13.4_

- [ ] 7. Multi-step consent form views
  - [ ] 7.1 Create form wizard layout with Alpine.js step navigation
    - Build multi-step form container with Alpine.js state management
    - Implement step indicator showing current section and completion status
    - Add next/previous navigation between sections
    - Implement section validation before navigation (prevent moving forward with invalid data)
    - Show field-level error messages adjacent to invalid fields within 1 second
    - _Requirements: 12.2, 12.3, 12.7_

  - [ ] 7.2 Implement Section: Patient Identity (Step 1)
    - Create form fields: nama, tanggal_lahir (date picker), age (auto-calculated read-only), nomor_rekam_medis, nik, alamat, no_telepon
    - Implement auto-age calculation on date of birth change using Alpine.js
    - Add client-side validation: NIK (16 digits), MRN (alphanumeric 6-20), phone (08xx, 10-13 digits)
    - Display validation errors without clearing other fields
    - _Requirements: 1.1, 1.2, 1.3, 1.4, 1.5, 1.6_

  - [ ] 7.3 Implement Section: Signatory Information (Step 2)
    - Create signatory fields: nama, tanggal_lahir, age (auto-calculated), alamat, no_telepon, hubungan
    - Add "same as patient" toggle that auto-fills from patient data (values remain editable)
    - Implement guardian requirement logic: if patient ≤ 18, prevent patient as signatory
    - Show relationship dropdown (parent, spouse, guardian, sibling, other with free-text)
    - Validate phone number (10-15 digits, numeric only)
    - _Requirements: 2.1, 2.2, 2.3, 2.4, 2.5_

  - [ ] 7.4 Implement Section I: Consent for Care and Treatment (Step 3)
    - Display full Indonesian text of all 4 consent points for Section I
    - Add confirmation checkbox after consent text
    - Prevent form progression without checkbox confirmation
    - Record consent timestamp on confirmation
    - _Requirements: 3.1, 3.2, 3.3, 3.4_

  - [ ] 7.5 Implement Section II: Consent for Information Release (Step 4)
    - Display full text of Section II (information confidentiality, insurance/legal, family)
    - Create dynamic family member input (add/edit/remove) with Alpine.js
    - Enforce minimum 1, maximum 3 family members
    - Require nama (max 100) and hubungan (max 50) for each member
    - Show error when attempting to add 4th member
    - _Requirements: 4.1, 4.2, 4.3, 4.4, 4.5_

  - [ ] 7.6 Implement Section III: Rights and Obligations (Step 5)
    - Display all 7 patient rights (Hak Pasien) as listed items
    - Display all 4 patient obligations (Kewajiban Pasien) as listed items
    - Add acknowledgment checkbox/control
    - Prevent progression without acknowledgment
    - Record acknowledgment timestamp
    - _Requirements: 5.1, 5.2, 5.3, 5.4, 5.5_

  - [ ] 7.7 Implement Section IV: Inpatient Information (Step 6)
    - Display 5 inpatient policy points
    - Show fields: room class dropdown (Kelas I, II, III, VIP), treating doctor name, admission date
    - Implement "not applicable" toggle for outpatient (rawat jalan) cases
    - Skip validation when marked not applicable
    - Validate all inpatient fields when applicable
    - _Requirements: 6.1, 6.2, 6.3, 6.4, 6.5_

  - [ ] 7.8 Implement Section V: Privacy (Step 7)
    - Display privacy policy text (max 1 companion, visitor access)
    - Add radio/toggle for "mengijinkan" / "tidak mengijinkan" visitor access
    - Show restricted visitors text field when "tidak mengijinkan" selected
    - Add privacy policy confirmation indicator
    - Record visitor access preference
    - _Requirements: 7.1, 7.2, 7.3, 7.4, 7.5_

  - [ ] 7.9 Implement Section VI: Cost Information (Step 8)
    - Display cost information statement text (RS Tk. IV 03.07.04 Guntur)
    - Add single checkbox (default unchecked) for cost acknowledgment
    - Prevent submission without checkbox, show validation within 1 second
    - Record acknowledgment status
    - _Requirements: 8.1, 8.2, 8.3, 8.4_

  - [ ] 7.10 Implement Section VII: Digital Signatures (Step 9)
    - Integrate signature_pad.js for patient/guardian signature pad
    - Integrate signature_pad.js for hospital staff (Petugas RS) signature pad
    - Add "Nama Jelas" text field under each signature pad
    - Label as "Wali" when patient is minor (≤ 18)
    - Add clear/redo button for each signature pad
    - Validate signatures are not empty canvas before submission
    - Auto-record date and time with second precision on signing
    - Store signatures as PNG via SignatureService
    - _Requirements: 9.1, 9.2, 9.3, 9.4, 9.5, 9.6, 9.7, 9.8_

- [ ] 8. Checkpoint - Form views complete
  - Ensure all form sections render correctly, navigation works, and validation fires properly. Ask the user if questions arise.

- [ ] 9. PDF generation
  - [ ] 9.1 Create PDF template matching RM-064/RSG layout
    - Design A4 Blade template with hospital header: "DETASEMEN KESEHATAN WILAYAH 03.04.02 / RUMAH SAKIT TINGKAT IV 03.07.04 GUNTUR"
    - Add form code "RM-064/RSG" as footer on each page
    - Layout all 7 sections matching original paper form structure
    - Include patient identity data, all consent confirmations, family members, privacy preferences
    - Render signature images at minimum 150 DPI
    - Limit output to maximum 3 pages A4
    - _Requirements: 11.1, 11.2, 11.3_

  - [ ] 9.2 Implement PDF generation logic in PdfExportService
    - Use barryvdh/laravel-dompdf to render Blade template to PDF
    - Validate form completeness before generation (reject incomplete with error)
    - Store generated PDF in configured storage
    - Implement streaming download
    - Ensure generation completes within 10 seconds
    - _Requirements: 11.4, 11.5_

  - [ ]* 9.3 Write unit tests for PDF generation
    - Test PDF contains all sections
    - Test rejection of incomplete forms
    - Test header and footer presence
    - **Property 8: PDF Completeness** - Generated PDFs contain all 7 sections + patient header + signatures
    - **Validates: Requirements 11.1, 11.2, 11.3, 11.4**

- [ ] 10. Dashboard and search
  - [ ] 10.1 Create dashboard view with statistics
    - Display total forms count, forms by status (draft/completed/voided) with distinct visual indicators
    - Show recent 10 forms in a table
    - Add patient count statistics
    - Use Tailwind cards for stat display
    - _Requirements: 10.1, 10.5_

  - [ ] 10.2 Implement consent form list with search and pagination
    - Create paginated table: patient name, Medical_Record_Number, date created, status columns
    - Default sort by date created descending, 10 items per page
    - Add search input (3-character minimum) filtering by nama, MRN, or NIK
    - Display results within 2 seconds of search
    - Show "no consent forms found" message when empty
    - Show error message with retry option on data load failure
    - _Requirements: 10.1, 10.2, 10.5, 10.6, 10.7_

  - [ ] 10.3 Create consent form detail view
    - Display all patient information and consent sections in read-only format
    - Show signature images
    - Add PDF download button for completed forms
    - Add void button for completed forms (with confirmation)
    - Show form status with visual indicator
    - _Requirements: 10.3, 10.5_

- [ ] 11. Checkpoint - Full feature integration
  - Ensure dashboard displays correctly, search works, PDF generates, and all form flows complete end-to-end. Ask the user if questions arise.

- [ ] 12. Error handling, audit trail, and polish
  - [ ] 12.1 Implement comprehensive error handling
    - Add try-catch in controllers with appropriate HTTP responses
    - Implement optimistic locking on consent form updates (check updated_at)
    - Return 409 on concurrent edit conflict
    - Retain form data in session for 10 minutes on save failure
    - Add user-friendly error pages (404, 500, 422)
    - _Requirements: 14.4, 12.6_

  - [ ] 12.2 Implement audit trail logging
    - Log form creation, modification, submission, voiding actions
    - Record user, action, timestamp, and form ID
    - Ensure audit entries are created within database transactions
    - _Requirements: 14.5_

  - [ ] 12.3 Add success/error notification system
    - Implement toast notifications using Alpine.js
    - Success: auto-dismiss after 5 seconds
    - Error: persist until manually dismissed
    - Show appropriate messages for all form actions
    - _Requirements: 12.5, 12.6_

  - [ ]* 12.4 Write property test for form immutability
    - **Property 4: Form Immutability** - No field modifications permitted after status='completed'
    - **Validates: Requirements 14.3**

  - [ ]* 12.5 Write property test for inpatient section requirement
    - **Property 5: Inpatient Section Requirement** - If is_inpatient=true, inpatient consent fields must be true
    - **Validates: Requirements 6.4**

  - [ ]* 12.6 Write property test for NIK uniqueness
    - **Property 6: NIK Uniqueness** - No two active patients share the same NIK
    - **Validates: Requirements 1.6, 14.1**

  - [ ]* 12.7 Write integration tests for complete form flow
    - Test full form creation → fill all sections → submit with signatures → generate PDF
    - Test search with various queries
    - Test void flow
    - Test draft deletion
    - _Requirements: 10.1, 10.2, 14.3, 14.7_

- [ ] 13. Final checkpoint - Application complete
  - Ensure all tests pass, all features work end-to-end, and the application is ready for use. Ask the user if questions arise.

## Notes

- Tasks marked with `*` are optional and can be skipped for faster MVP
- Each task references specific requirements for traceability
- Checkpoints ensure incremental validation
- Property tests validate universal correctness properties from the design document
- The application uses Tailwind CSS for styling, Alpine.js for interactivity, and signature_pad.js for digital signatures
- PDF generation uses barryvdh/laravel-dompdf matching the RM-064/RSG paper form layout
- All consent text is in Indonesian (Bahasa Indonesia) matching the original hospital document

## Task Dependency Graph

```json
{
  "waves": [
    { "id": 0, "tasks": ["1.1"] },
    { "id": 1, "tasks": ["1.2", "1.3"] },
    { "id": 2, "tasks": ["2.1"] },
    { "id": 3, "tasks": ["2.2", "2.3"] },
    { "id": 4, "tasks": ["4.1", "4.5"] },
    { "id": 5, "tasks": ["4.2", "4.3", "4.4"] },
    { "id": 6, "tasks": ["4.6", "4.7", "4.8", "6.4"] },
    { "id": 7, "tasks": ["6.1", "6.2", "6.3"] },
    { "id": 8, "tasks": ["7.1"] },
    { "id": 9, "tasks": ["7.2", "7.3", "7.4", "7.5", "7.6", "7.7", "7.8", "7.9", "7.10"] },
    { "id": 10, "tasks": ["9.1"] },
    { "id": 11, "tasks": ["9.2", "9.3"] },
    { "id": 12, "tasks": ["10.1", "10.2", "10.3"] },
    { "id": 13, "tasks": ["12.1", "12.2", "12.3"] },
    { "id": 14, "tasks": ["12.4", "12.5", "12.6", "12.7"] }
  ]
}
```
