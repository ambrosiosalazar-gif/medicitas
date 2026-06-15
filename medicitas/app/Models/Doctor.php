<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Doctor extends Model
{
    protected $fillable = ['first_name', 'last_name', 'license_number', 'specialty_id'];

    public function specialty(): BelongsTo
    {
        return $this->belongsTo(Specialty::class);
    }
}