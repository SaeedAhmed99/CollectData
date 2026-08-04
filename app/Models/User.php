<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Support\Permissions;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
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
        'permissions',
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
            'is_super_admin' => 'boolean',
            'permissions' => 'array',
        ];
    }

    /* ===================================================================
     | الصلاحيات
     |=================================================================== */

    /**
     * السوبر أدمن — يتجاوز كل الصلاحيات.
     */
    public function isSuperAdmin(): bool
    {
        return (bool) $this->is_super_admin;
    }

    /**
     * الصلاحيات المعروفة الممنوحة لهذا الحساب.
     *
     * @return array<int, string>
     */
    public function grantedPermissions(): array
    {
        if ($this->isSuperAdmin()) {
            return Permissions::all();
        }

        return Permissions::onlyKnown($this->permissions ?? []);
    }

    /**
     * هل يملك الحساب هذه الصلاحية؟
     */
    public function hasPermission(string $ability): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return in_array($ability, $this->permissions ?? [], true);
    }

    /**
     * هل يملك أي صلاحية من المجموعة المُمرَّرة؟
     *
     * @param  array<int, string>  $abilities
     */
    public function hasAnyPermission(array $abilities): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return array_intersect($abilities, $this->permissions ?? []) !== [];
    }

    /**
     * هل يملك الحساب أي صلاحية على الإطلاق؟
     */
    public function hasAnyAccess(): bool
    {
        return $this->isSuperAdmin() || $this->grantedPermissions() !== [];
    }
}
