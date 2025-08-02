<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    // Quais campos podem ser preenchidos em massa (mass assignment)
    protected $fillable = [
        'name',
        'cnpj',
        'email',
        'phone',
        'address',
        'city',
        'state',
        'postal_code',
    ];

    // Relacionamento: uma Company tem muitos Taxes, Accountings e Financials
    public function taxes()
    {
        return $this->hasMany(Tax::class);
    }

    public function accountings()
    {
        return $this->hasMany(Accounting::class);
    }

    public function financials()
    {
        return $this->hasMany(Financial::class);
    }
}