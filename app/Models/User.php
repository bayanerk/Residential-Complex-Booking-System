<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Filament\Models\Contracts\HasTenants;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

class User extends Authenticatable implements FilamentUser
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'compound_name',
        'apartment_number',
        'role', // ✅ إضافة الدور للسماح بتحديثه
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * تحديد إمكانية الوصول إلى لوحة تحكم Filament
     * فقط المستخدمين الذين لديهم role = 'admin' يمكنهم الدخول
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->role === 'admin'; // ✅ السماح فقط للأدمن بالدخول
    }

    /**
     * علاقة المستخدم بالطلبات (Helps)
     */
    public function forHelps()
    {
        return $this->hasMany(Help::class);
    }

    /**
     * علاقة المستخدم بالحجوزات (Reservations)
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
