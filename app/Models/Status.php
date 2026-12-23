<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Status extends Model
{
    public const PENDING = 1;

    public const ASSIGNED = 2;

    public const RUNNING = 3;

    public const COMPLETED = 4;

    public const CANCELLED = 5;

    /** @var array<int, string> */
    public const NAMES = [
        self::PENDING => 'Pending',
        self::ASSIGNED => 'Assigned',
        self::RUNNING => 'Running',
        self::COMPLETED => 'Completed',
        self::CANCELLED => 'Cancelled',
    ];

    protected $primaryKey = 's_id';

    protected $fillable = [
        's_name',
    ];

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class, 'status', 's_id');
    }

    public static function nameFor(?int $statusId): string
    {
        return self::NAMES[$statusId] ?? 'Unknown';
    }
}
