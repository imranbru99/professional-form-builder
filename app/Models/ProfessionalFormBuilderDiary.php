<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalFormBuilderDiary extends Model
{
    protected $table = 'b0629_diary';

    protected $fillable = ['location_name', 'entry_body', 'minutes_spent', 'public_flag', 'happened_on', 'happened_at'];

    protected $casts = ['public_flag' => 'boolean', 'happened_on' => 'date', 'happened_at' => 'datetime'];
}
