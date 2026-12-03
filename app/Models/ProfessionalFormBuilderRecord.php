<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalFormBuilderRecord extends Model
{
    protected $table = 'b0629_record';

    protected $fillable = ['matter_code', 'opened_on', 'hours_logged', 'fee_amount', 'matter_note', 'balance_due'];

    protected $casts = ['opened_on' => 'date', 'hours_logged' => 'decimal:2', 'fee_amount' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
