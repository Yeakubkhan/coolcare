<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'profile_photo_url', 'u_role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'u_role' => 'integer',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'u_role', 'role_id');
    }

    public function assignedJobs(): HasMany
    {
        return $this->hasMany(Customer::class, 'assigned_tec', 'id');
    }

    protected function roleName(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->role?->role_name
            ?? (isset(Role::NAMES[(int) $this->u_role]) ? Role::NAMES[(int) $this->u_role] : null));
    }

    public function hasRole(string $roleName): bool
    {
        return $this->role_name === $roleName;
    }

    public function isSuperAdmin(): bool
    {
        return (int) $this->u_role === Role::SUPER_ADMIN || $this->hasRole(Role::SUPER_ADMIN_NAME);
    }

    public function isAdmin(): bool
    {
        return (int) $this->u_role === Role::ADMIN || $this->hasRole(Role::ADMIN_NAME);
    }

    public function isStaff(): bool
    {
        return (int) $this->u_role === Role::STAFF || $this->hasRole(Role::STAFF_NAME);
    }

    public function isTechnician(): bool
    {
        return (int) $this->u_role === Role::TECHNICIAN || $this->hasRole(Role::TECHNICIAN_NAME);
    }

    /**
     * Super Admin and Admin manage everything (money included).
     */
    public function isAdminOrSuperAdmin(): bool
    {
        return $this->isSuperAdmin() || $this->isAdmin();
    }

    /**
     * Staff must never see money figures; everyone else may see money
     * relevant to them (technicians only for their own jobs).
     */
    public function canSeeMoney(): bool
    {
        return ! $this->isStaff();
    }

    /**
     * @param  Builder<User>  $query
     * @return Builder<User>
     */
    public function scopeWithRole(Builder $query, int $roleId): Builder
    {
        return $query->where('u_role', $roleId);
    }

    /**
     * @param  Builder<User>  $query
     * @return Builder<User>
     */
    public function scopeTechnicians(Builder $query): Builder
    {
        return $query->withRole(Role::TECHNICIAN);
    }
}
