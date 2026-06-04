<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ConsentForm extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_id',
        'created_by',
        'status',
        'consent_treatment',
        'consent_treatment_at',
        'consent_info_release',
        'acknowledged_rights',
        'acknowledged_rights_at',
        'is_inpatient',
        'room_class',
        'treating_doctor',
        'admission_date',
        'allow_visitor_access',
        'restricted_visitor_names',
        'consent_cost_info',
        'signed_at',
        'voided_by',
        'voided_at',
        'void_reason',
    ];

    protected $casts = [
        'consent_treatment' => 'boolean',
        'consent_info_release' => 'boolean',
        'acknowledged_rights' => 'boolean',
        'is_inpatient' => 'boolean',
        'allow_visitor_access' => 'boolean',
        'consent_cost_info' => 'boolean',
        'consent_treatment_at' => 'datetime',
        'acknowledged_rights_at' => 'datetime',
        'admission_date' => 'date',
        'signed_at' => 'datetime',
        'voided_at' => 'datetime',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function familyMembers(): HasMany
    {
        return $this->hasMany(ConsentFamilyMember::class);
    }

    public function signatories(): HasMany
    {
        return $this->hasMany(ConsentSignatory::class);
    }

    public function signatures(): HasMany
    {
        return $this->hasMany(Signature::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'draft' => 'bg-yellow-100 text-yellow-800',
            'completed' => 'bg-green-100 text-green-800',
            'voided' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}
