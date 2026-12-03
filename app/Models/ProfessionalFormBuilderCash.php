<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalFormBuilderCash extends Model
{
    protected $table = 'b0629_cash';

    protected $fillable = ['money_title', 'method_name', 'reference_code', 'currency_code', 'approved_flag', 'money_note'];

    protected $casts = ['approved_flag' => 'boolean'];
}
