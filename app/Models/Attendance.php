<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;
    protected $fillable = [
        'device_sn',
        'user_id',
        'biometric_id',
        'timestamp',
        'status',
        'type',
        'verified',         // optional: 0=not verified, 1=verified, etc.
        'work_code',        // optional: if device supports it
    ];

    protected $casts = [
        'timestamp' => 'datetime',
        'status'    => 'integer',
        'type'      => 'integer',
        'verified'  => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function device()
    {
        return $this->belongsTo(Device::class, 'device_sn', 'sn');
    }
}
