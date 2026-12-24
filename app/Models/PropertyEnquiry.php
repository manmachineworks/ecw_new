<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyEnquiry extends Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected function casts(): array
    {
        return ['contact_consent' => 'boolean', 'can_use_for_car_wash' => 'boolean', 'area' => 'decimal:2', 'frontage' => 'decimal:2'];
    }
}
