<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $primaryKey = 'c_id';

    protected $fillable = [
        'c_name',
        'c_phone',
        'c_address',
        'c_problem',
        'assigned_tec',
        'price',
        'paid_amount',
        'status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'assigned_tec' => 'integer',
            'price' => 'integer',
            'paid_amount' => 'integer',
            'status' => 'integer',
        ];
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_tec', 'id')->withTrashed();
    }

    public function statusname(): BelongsTo
    {
        return $this->belongsTo(Status::class, 'status', 's_id');
    }

    protected function dueAmount(): Attribute
    {
        return Attribute::get(fn (): int => max(0, (int) ($this->price ?? 0) - (int) ($this->paid_amount ?? 0)));
    }

    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn (): string => $this->statusname?->s_name ?? Status::nameFor($this->status));
    }

    public function isUnassigned(): bool
    {
        return empty($this->assigned_tec);
    }

    /**
     * @param  Builder<Customer>  $query
     * @return Builder<Customer>
     */
    public function scopeUnassigned(Builder $query): Builder
    {
        return $query->where(function (Builder $innerQuery): void {
            $innerQuery->whereNull('assigned_tec')
                ->orWhere('assigned_tec', '')
                ->orWhere('assigned_tec', 0);
        });
    }

    /**
     * @param  Builder<Customer>  $query
     * @return Builder<Customer>
     */
    public function scopeAssigned(Builder $query): Builder
    {
        return $query->whereNotNull('assigned_tec')
            ->where('assigned_tec', '!=', '')
            ->where('assigned_tec', '!=', 0);
    }
}
