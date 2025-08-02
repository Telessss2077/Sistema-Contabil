<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

        /**
     * Os impostos (taxes) lançados por este usuário.
     */
    public function taxes()
    {
        return $this->hasMany(\App\Models\Tax::class);
    }

    /**
     * As entradas de contabilidade (accountings) deste usuário.
     */
    public function accountings()
    {
        return $this->hasMany(\App\Models\Accounting::class);
    }

    /**
     * Os lançamentos financeiros (financials) deste usuário.
     */
    public function financials()
    {
        return $this->hasMany(\App\Models\Financial::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
    // ————————————————————————————
    // Outros métodos do modelo…
    // ————————————————————————————
}
