<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{

    protected $primaryKey = 'c_id';

    protected $fillable = [
    'c_name',
    'c_phone',
    'c_address',
    'c_problem',
    'assigned_tec',
    'price',
    'status',
    ];

     public function technician()
    {
        // 'assigned_tec' হলো customers টেবিলের কলাম, এবং 'id' হলো users টেবিলের প্রাইমারি কি
        return $this->belongsTo(User::class, 'assigned_tec', 'id');
    }

     public function statusname()
    {
        // 'assigned_tec' হলো customers টেবিলের কলাম, এবং 'id' হলো users টেবিলের প্রাইমারি কি
        return $this->belongsTo(Status::class, 'status', 's_id');
    }
}