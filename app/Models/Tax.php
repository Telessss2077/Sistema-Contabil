<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tax extends Model
{
    protected $fillable = ['user_id', 'company_id', 'type_tax', 'tax_name', 'value', 'due_date', 'competence_month', 'status'];

    public function user() { return $this->belongsTo(User::class); }
    public function company() { return $this->belongsTo(Company::class); }
    // idem para Accounting e Financial
}
