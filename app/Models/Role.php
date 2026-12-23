<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    public const SUPER_ADMIN = 1;

    public const ADMIN = 2;

    public const STAFF = 3;

    public const TECHNICIAN = 4;

    public const SUPER_ADMIN_NAME = 'Super Admin';

    public const ADMIN_NAME = 'Admin';

    public const STAFF_NAME = 'Staff';

    public const TECHNICIAN_NAME = 'Technician';

    /** @var array<int, string> */
    public const NAMES = [
        self::SUPER_ADMIN => self::SUPER_ADMIN_NAME,
        self::ADMIN => self::ADMIN_NAME,
        self::STAFF => self::STAFF_NAME,
        self::TECHNICIAN => self::TECHNICIAN_NAME,
    ];

    protected $primaryKey = 'role_id';

    protected $fillable = [
        'role_name',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'u_role', 'role_id');
    }
}
