<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Service;
use App\Models\Category;
use App\Models\Medicine;
use App\Notifications\PharmacistResetPasswordNotification;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Auth\Passwords\CanResetPassword as CanResetPasswordTrait;

class Pharmacist extends Authenticatable implements CanResetPassword
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, CanResetPasswordTrait;
    protected $guard ='pharmacist';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'Phone',
        'address',
        'latitude',
        'longitude',
        'status',
        'certificateId',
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
     * Send the password reset notification.
     *
     * @param  string  $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new PharmacistResetPasswordNotification($token));
    }

    

    public function catigories(){
        return $this->hasMany(Category::class);
    }

    public function services(){
        return $this->hasMany(Service::class);
    }

    public function medicines(){
        return $this->hasMany(Medicine::class);
    }

    public function reseive(): MorphOne
    {
        return $this->morphOne(Message::class, 'reseiveable');
    }

    public function send(): MorphOne
    {
        return $this->morphOne(Message::class, 'sendable');
    }

    public function appointments()
{
    return $this->belongsToMany(Appointment::class, 'appointment_pharmacist');
}
}
