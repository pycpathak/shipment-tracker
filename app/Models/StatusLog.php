<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatusLog extends Model
{
    use HasFactory;

    public $timestamps = false; // we manage created_at manually in migration
    protected $fillable = [
        'shipment_id',
        'status',
        'location',
        'created_at',
    ];

    protected $dates = ['created_at'];

    public function shipment()
    {
        return $this->belongsTo(Shipment::class);
    }
}