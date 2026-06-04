<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ConsentSignatory extends Model
{
    protected $fillable = [
        'consent_form_id',
        'role',
        'nama',
        'tanggal_lahir',
        'alamat',
        'no_telepon',
        'hubungan_dengan_pasien',
        'tanggal_ttd',
        'jam_ttd',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function consentForm(): BelongsTo
    {
        return $this->belongsTo(ConsentForm::class);
    }

    public function signature(): HasOne
    {
        return $this->hasOne(Signature::class, 'signatory_id');
    }
}
