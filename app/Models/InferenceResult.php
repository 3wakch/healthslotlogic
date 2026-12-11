<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InferenceResult extends Model
{
    protected $fillable = ['appointment_id', 'activated_rules', 'deductions', 'explanation'];

    protected function casts(): array
    {
        return ['activated_rules' => 'array', 'deductions' => 'array'];
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }
}
