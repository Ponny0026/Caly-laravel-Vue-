<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;


class User extends Authenticatable
{
    // Funzione per recuperare i dati di SVILUPPO e renderla riutulizzabile per le condizioni di protezione
    public function isSystemAccount()
    {
        return $this->email === '';
    }
        

    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'email',
        'name',
        'lastname',
        'password',
        'telephone',
        'telephone_mobile',
        'photo',
        'signature',
        'social',
        'notes',
        'locale',
        'type',
        'active',
        'is_blocked',
        'must_change_password',
    ];


    protected $attributes = [
        'locale' => 'en',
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

    protected $casts = [
        'must_change_password' => 'boolean',
    ];
    


    /*protected $appends = ['photo'];

    public function getPhotoAttribute()
    {
        return $this->attributes['photo']
            ? 'data:image/png;base64,' . $this->attributes['photo']
            : null;
    }*/
}
