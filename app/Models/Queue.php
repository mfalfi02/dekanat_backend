<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Queue extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_type',
        'user_id',
        'service_id',
        'queue_number',
        'status',
        'completed_at',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
