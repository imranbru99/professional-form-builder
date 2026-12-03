<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalFormBuilderParty extends Model
{
    protected $table = 'b0629_party';

    protected $fillable = ['account_name', 'contact_name', 'reference_code', 'quantity_count', 'handler_name', 'source_name'];

    protected $casts = [];
}
