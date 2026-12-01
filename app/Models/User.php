<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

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
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    /**
     * Si la cuenta de demostración está configurada (ver config/demo.php).
     */
    public static function demoEnabled(): bool
    {
        return config('demo.email') !== '' && config('demo.password') !== '';
    }

    /**
     * Si este usuario es la cuenta de demostración compartida.
     */
    public function isDemo(): bool
    {
        return static::demoEnabled() && mb_strtolower($this->email) === config('demo.email');
    }

    /**
     * Informes (Excel procesados) que subió el usuario.
     */
    public function paymentReports(): HasMany
    {
        return $this->hasMany(PaymentReport::class);
    }
}
