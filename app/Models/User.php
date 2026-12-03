<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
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
        'locale',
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
     * Hanya email domain perusahaan (atau yang terdaftar di ADMIN_EMAILS) yang boleh masuk /admin.
     * Atur di config/pengajuan.php → admin.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        $email  = strtolower((string) $this->email);
        $domain = strtolower((string) config('pengajuan.admin.email_domain'));
        $daftar = array_map('strtolower', config('pengajuan.admin.emails', []));

        return ($domain !== '' && str_ends_with($email, '@' . $domain))
            || in_array($email, $daftar, true);
    }
}
