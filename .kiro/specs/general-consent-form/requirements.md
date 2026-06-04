# Requirements Document

## Introduction

This document specifies the requirements for a General Consent (Persetujuan Umum) web application built with PHP Laravel 11. The application digitizes the General Consent form used by Rumah Sakit Tingkat IV 03.07.04 Guntur (document code RM-064/RSG). It enables hospital administrators to create, manage, and store patient general consent forms electronically with a modern, user-friendly interface.

## Glossary

- **System**: The General Consent web application built with Laravel 11
- **Admin**: Hospital administrative staff who manages consent forms
- **Patient**: A person receiving medical care at the hospital
- **Signatory**: The person signing the consent form (patient or authorized representative)
- **Consent_Form**: The digital representation of the RM-064/RSG General Consent document
- **Medical_Record_Number**: A unique identifier assigned to each patient (Nomor Rekam Medis)
- **NIK**: Nomor Induk Kependudukan (Indonesian national identification number, exactly 16 digits)
- **Form_Builder**: The UI component that renders the multi-section consent form
- **Dashboard**: The main interface for managing and viewing consent forms
- **PDF_Generator**: The component that produces printable PDF output of completed forms

## Requirements

### Requirement 1: Patient Identity Management

**User Story:** As an Admin, I want to input and store patient identity information, so that each consent form is properly linked to a specific patient.

#### Acceptance Criteria

1. THE System SHALL provide input fields for patient name (maximum 255 characters), date of birth (date picker), age (auto-calculated, read-only), Medical_Record_Number (maximum 20 characters), NIK (exactly 16 digits), address (maximum 500 characters), and phone number (10 to 13 digits, starting with 08) in the Patient Identity section.
2. WHEN a consent form is created, THE System SHALL require patient name, Medical_Record_Number, and NIK as mandatory fields and prevent form submission until all mandatory fields contain valid values.
3. WHEN a Medical_Record_Number is entered, THE System SHALL validate that it contains only alphanumeric characters and matches a length between 6 and 20 characters.
4. WHEN a date of birth is provided, THE System SHALL auto-calculate and display the patient age in completed years based on the difference between the date of birth and the current date.
5. IF a mandatory field is left empty or a field fails validation, THEN THE System SHALL display an error message indicating which field is invalid and what the expected format is, without clearing the other filled fields.
6. WHEN a NIK is entered, THE System SHALL validate that it consists of exactly 16 numeric digits.

### Requirement 2: Signatory Information

**User Story:** As an Admin, I want to record who signs the consent form and their relationship to the patient, so that the legal signatory is properly documented.

#### Acceptance Criteria

1. THE System SHALL provide input fields for signatory name (maximum 100 characters), date of birth (date picker), age (auto-calculated), address (maximum 255 characters), phone number (10 to 15 digits), and relationship to patient, with name, date of birth, address, and phone number as mandatory fields.
2. WHEN the signatory is the patient themselves, THE System SHALL auto-fill all signatory fields from the patient identity data, and auto-filled values SHALL remain editable.
3. WHEN the patient is aged 18 years or younger and unmarried, THE System SHALL require a guardian to sign and SHALL prevent the patient from being selected as the signatory.
4. WHEN the signatory is not the patient, THE System SHALL require the relationship field to be selected from a defined set of values: parent, spouse, guardian, sibling, or other (with free-text specification).
5. THE System SHALL validate that signatory phone number contains only numeric characters with a minimum length of 10 digits and maximum length of 15 digits.

### Requirement 3: Section I - Consent for Care and Treatment

**User Story:** As an Admin, I want to record the patient's consent for care and treatment, so that the hospital has documented agreement for medical services.

#### Acceptance Criteria

1. THE System SHALL display the full text of Section I (Persetujuan untuk Perawatan dan Pengobatan) covering all four points: (1) consent to outpatient/inpatient care, (2) treatment includes radiology, blood tests, and routine procedures such as IV and injections, (3) consent does not include invasive or high-risk procedures requiring separate consent, and (4) if the patient discontinues treatment, the hospital is not responsible for adverse outcomes.
2. THE System SHALL provide a confirmation checkbox for the care and treatment consent, positioned after the full consent text is displayed.
3. IF the consent for care and treatment checkbox is not confirmed at the time of form submission, THEN THE System SHALL prevent form submission and display a validation message indicating that care and treatment consent is required.
4. WHEN the Admin confirms the care and treatment consent and submits the form, THE System SHALL record the consent confirmation along with a timestamp of when consent was given.

### Requirement 4: Section II - Consent for Information Release

**User Story:** As an Admin, I want to document the patient's consent for information release and specify authorized family members, so that the hospital knows who may receive patient information.

#### Acceptance Criteria

1. THE System SHALL display the full text of Section II (Persetujuan Pelepasan Informasi) explaining: (1) patient information confidentiality, (2) authorization for insurance/government/legal disclosure, and (3) authorization for family member disclosure.
2. THE System SHALL provide fields to add a minimum of 1 and a maximum of 3 authorized family members who may receive patient information.
3. WHEN an authorized family member is added, THE System SHALL require the family member's name (maximum 100 characters) and relationship to patient (maximum 50 characters).
4. THE System SHALL allow the Admin to add, edit, and remove authorized family members from the list.
5. IF the Admin attempts to add more than 3 authorized family members, THEN THE System SHALL prevent the addition and display a message indicating that the maximum of 3 family members has been reached.

### Requirement 5: Section III - Rights and Obligations

**User Story:** As an Admin, I want to present and record acknowledgment of patient rights and obligations, so that the patient confirms they understand their rights and responsibilities.

#### Acceptance Criteria

1. THE System SHALL display all 7 patient rights (Hak Pasien) as defined in the RM-064/RSG form under subsection A, including: right to health information, right to adequate explanation, right to quality care per medical needs, right to refuse or accept treatment (except for disease prevention/KLB), right to access medical records, right to a second opinion, and other rights per applicable law.
2. THE System SHALL display all 4 patient obligations (Kewajiban Pasien) as defined in the RM-064/RSG form under subsection B, including: obligation to provide complete honest health information, obligation to follow medical advice, obligation to comply with facility rules, and obligation to pay for services received.
3. THE System SHALL provide a selectable acknowledgment control that the patient must activate to confirm they have been informed of their rights and obligations.
4. IF the acknowledgment control has not been activated at the time of form submission, THEN THE System SHALL prevent form submission and display a validation message indicating that rights and obligations confirmation is required.
5. WHEN the acknowledgment control is activated and the form is submitted, THE System SHALL record the confirmation status along with the date and time of acknowledgment.

### Requirement 6: Section IV - Inpatient Information

**User Story:** As an Admin, I want to record inpatient-specific information, so that patients admitted for inpatient care have the relevant details documented.

#### Acceptance Criteria

1. THE System SHALL display Section IV (Informasi Rawat Inap) content covering the following 5 policy points: (1) no valuables allowed in inpatient rooms, (2) hospital provides official storage for patient belongings if no family available, (3) patient agrees to follow hospital rules including visiting hours, (4) accompanying family members must wear hospital-issued ID badges, and (5) visitors outside visiting hours must present ID.
2. THE System SHALL provide the following required fields for inpatient data: room class (selectable from predefined options), treating doctor name, and admission date.
3. WHERE the patient is registered as an outpatient (rawat jalan), THE System SHALL allow Section IV to be marked as not applicable and skip validation for inpatient fields.
4. IF the patient is registered as inpatient and any required inpatient field is left empty at the time of form submission, THEN THE System SHALL prevent form submission and display a validation message indicating which inpatient fields are missing.
5. THE System SHALL provide room class as a dropdown selection with predefined options (e.g., Kelas I, Kelas II, Kelas III, VIP).

### Requirement 7: Section V - Privacy

**User Story:** As an Admin, I want to document the patient's privacy preferences, so that the hospital respects patient privacy choices.

#### Acceptance Criteria

1. THE System SHALL display Section V (Privasi) content explaining: (1) patient may be accompanied by a maximum of 1 family member, additional companions require staff approval, and (2) patient may allow or disallow hospital to give visitor access.
2. THE System SHALL provide a toggle or radio button for the patient to select either "mengijinkan" (allow) or "tidak mengijinkan" (disallow) visitor access by family and friends.
3. WHEN the patient selects "tidak mengijinkan" (disallow), THE System SHALL provide a text field to specify names of persons who are not permitted to visit.
4. THE System SHALL provide a confirmation indicator that the patient has been informed of the privacy policy.
5. WHEN the privacy section is completed and submitted, THE System SHALL record the visitor access preference and any restricted visitor names.

### Requirement 8: Section VI - Cost Information

**User Story:** As an Admin, I want to record acknowledgment of cost information, so that the patient confirms they understand the financial aspects of their care.

#### Acceptance Criteria

1. THE System SHALL display Section VI (Informasi Biaya) content presenting the statement: that the patient understands the treatment cost or procedure cost information explained by hospital staff (RS Tk. IV 03.07.04 Guntur).
2. THE System SHALL provide a single checkbox as the confirmation indicator that the patient has been informed of cost-related information, defaulting to unchecked.
3. WHEN the cost information acknowledgment checkbox is not checked and the user attempts form submission, THE System SHALL prevent form submission and display a validation message within 1 second indicating that cost information acknowledgment is required.
4. WHEN the cost information acknowledgment checkbox is checked and the user submits the form, THE System SHALL record the acknowledgment status as confirmed.

### Requirement 9: Section VII - Signatures

**User Story:** As an Admin, I want to capture digital signatures with date and time, so that the consent form is legally signed and timestamped.

#### Acceptance Criteria

1. THE System SHALL provide a digital signature pad for the patient or guardian signature, along with a printed name (Nama Jelas) text field.
2. THE System SHALL provide a digital signature pad for the hospital staff (Petugas RS) signature, along with a printed name (Nama Jelas) text field.
3. WHEN the patient is aged 18 years or younger and unmarried, THE System SHALL label the patient signature as "Wali" (guardian) signature.
4. WHEN a signature is submitted, THE System SHALL automatically record the current date and time with precision to the second.
5. THE System SHALL require both patient/guardian signature and hospital staff signature, including their respective printed names, before the form can be finalized.
6. THE System SHALL store signatures as PNG image data associated with the consent form record.
7. THE System SHALL provide a clear/redo button for each signature pad to allow re-signing before final submission.
8. THE System SHALL validate that each signature contains a minimum of drawn content (not an empty canvas) before accepting it.

### Requirement 10: Form Management Dashboard

**User Story:** As an Admin, I want a dashboard to view, search, and manage all consent forms, so that I can efficiently access and administer patient consent records.

#### Acceptance Criteria

1. THE System SHALL display a paginated list of all consent forms on the Dashboard with columns for patient name, Medical_Record_Number, date created, and status, showing 10 forms per page, sorted by date created in descending order.
2. WHEN a search query of at least 3 characters is entered, THE System SHALL filter consent forms by partial match on patient name, Medical_Record_Number, or NIK, and display matching results within 2 seconds.
3. WHEN the Admin selects a consent form from the Dashboard, THE System SHALL display the full details of that consent form including all patient information, consent sections, and signature records.
4. THE System SHALL allow the Admin to create a new consent form from the Dashboard.
5. THE System SHALL indicate the status of each consent form as one of: draft, completed, or voided, using a distinct visual indicator for each status.
6. IF the search query returns no results or no consent forms exist, THEN THE System SHALL display a message indicating that no consent forms were found.
7. IF the Dashboard fails to load consent form data, THEN THE System SHALL display an error message indicating the data could not be retrieved and provide an option to retry.

### Requirement 11: PDF Generation

**User Story:** As an Admin, I want to generate a printable PDF of a completed consent form, so that a physical copy can be produced when needed.

#### Acceptance Criteria

1. WHEN the Admin requests a PDF export, THE PDF_Generator SHALL produce an A4-sized PDF document of up to 3 pages that mirrors the layout of the original RM-064/RSG paper form.
2. THE PDF_Generator SHALL include all patient data, consent confirmations, and signature images in the generated PDF, rendering signature images at a minimum resolution of 150 DPI.
3. THE PDF_Generator SHALL include the document header with the text "DETASEMEN KESEHATAN WILAYAH 03.04.02 / RUMAH SAKIT TINGKAT IV 03.07.04 GUNTUR" and the form code "RM-064/RSG" as a footer on each page.
4. IF the consent form record is incomplete or missing required fields (patient data, consent confirmations, or signature images), THEN THE PDF_Generator SHALL reject the export request and display an error message indicating which fields are missing.
5. WHEN the PDF is successfully generated, THE PDF_Generator SHALL make the file available for download within 10 seconds of the export request.

### Requirement 12: User Interface Design

**User Story:** As an Admin, I want a modern, clean, and intuitive user interface, so that I can efficiently manage consent forms without extensive training.

#### Acceptance Criteria

1. THE System SHALL use a responsive layout that functions correctly on desktop screens with a minimum width of 1024 pixels.
2. THE System SHALL present the consent form as a multi-step or sectioned layout divided into the 7 defined sections, displaying one section at a time with navigation controls to move between sections.
3. WHEN a user submits or navigates away from a section containing invalid fields, THE System SHALL display field-level error messages adjacent to each invalid field within 1 second of the action, indicating the specific validation rule that failed.
4. THE System SHALL use a consistent color scheme and typography throughout the application.
5. WHEN a form is saved successfully, THE System SHALL display a success notification within 2 seconds that automatically dismisses after 5 seconds.
6. IF a form save operation fails, THEN THE System SHALL display an error notification indicating the reason for failure, and the notification SHALL persist until the user manually dismisses it.
7. THE System SHALL indicate the user's current progress through the form sections by displaying which section is active and which sections have been completed.

### Requirement 13: Authentication and Authorization

**User Story:** As an Admin, I want to log in securely, so that only authorized staff can access and manage consent forms.

#### Acceptance Criteria

1. THE System SHALL require authentication before granting access to any consent form functionality.
2. WHEN invalid credentials are provided, THE System SHALL display a generic error message indicating that the credentials are invalid, without revealing whether the username or password was incorrect.
3. IF a user submits 5 consecutive failed login attempts, THEN THE System SHALL lock the account for 15 minutes and display a message indicating temporary lockout.
4. THE System SHALL provide a logout function that terminates the user session and redirects the user to the login page.
5. IF a session expires after 15 minutes of inactivity, THEN THE System SHALL redirect the user to the login page.
6. THE System SHALL require passwords to be at least 8 characters in length.

### Requirement 14: Data Persistence

**User Story:** As an Admin, I want all consent form data to be reliably stored, so that records are available for future reference.

#### Acceptance Criteria

1. THE System SHALL persist all consent form data in a relational database using soft deletes, ensuring no record is permanently removed from storage.
2. WHEN a consent form is saved, THE System SHALL store a timestamp indicating the last modification with precision to the second.
3. THE System SHALL prevent deletion of completed consent forms; only voiding is permitted. WHEN a consent form is voided, THE System SHALL mark the record as voided, record the voiding user and timestamp, and retain the original form data intact and queryable.
4. IF a database error occurs during save, THEN THE System SHALL display an error message indicating the save failed and retain the form data in the current session for a minimum of 10 minutes to allow retry.
5. WHEN a consent form is created, modified, or voided, THE System SHALL record an audit trail entry capturing the action performed, the user who performed it, and the timestamp of the action.
6. THE System SHALL retain all consent form records, including voided records, for a minimum of 7 years from the date of last modification.
7. IF a consent form is in draft status and has not been completed, THEN THE System SHALL permit the creating user to delete the draft, applying a soft delete that preserves the record in the database.
