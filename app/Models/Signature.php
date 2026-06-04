<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Signature extends Model
{
    protected $fillable = ['consent_form_id', 'signatory_id', 'image_path', 'signed_at'];

    protected $casts = [
        'signed_at' => 'datetime',
    ];

    public function consentForm(): BelongsTo
    {
        return $this->belongsTo(ConsentForm::class);
    }

    public function signatory(): BelongsTo
    {
        return $this->belongsTo(ConsentSignatory::class, 'signatory_id');
    }
}
