<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsentFamilyMember extends Model
{
    protected $fillable = ['consent_form_id', 'nama', 'hubungan'];

    public function consentForm(): BelongsTo
    {
        return $this->belongsTo(ConsentForm::class);
    }
}
