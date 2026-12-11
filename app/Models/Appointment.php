<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Appointment extends Model
{
    protected $fillable = ['appointment_type', 'consultation_type', 'documents_provided', 'confirmation_received'];

    protected function casts(): array
    {
        return ['documents_provided' => 'boolean', 'confirmation_received' => 'boolean'];
    }

    public function inferenceResult(): HasOne
    {
        return $this->hasOne(InferenceResult::class);
    }
}
