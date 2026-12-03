<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalFormBuilderCrew extends Model
{
    protected $table = 'b0629_crew';

    protected $fillable = ['role_title', 'shift_name', 'hourly_rate', 'hired_on', 'hours_week', 'review_on'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date', 'review_on' => 'date'];
}
