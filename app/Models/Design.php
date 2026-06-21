<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Design extends Model
{
    use HasFactory;

    protected $table = 'designs';

    protected $fillable = [
        'name', 'code',
        'meters_per_kg', 'weight_per_meter',
        'meter_per_qty', 'weight_per_qty',
        'description',
    ];

    protected $casts = [
        'meters_per_kg'   => 'decimal:4',
        'weight_per_meter'=> 'decimal:4',
        'meter_per_qty'   => 'decimal:4',
        'weight_per_qty'  => 'decimal:4',
    ];

    public function warps()
    {
        return $this->hasMany(Warp::class);
    }

    // Calculate total meters from warp weight (warp entry use)
    public function calculateTotalMeters($warpWeight)
    {
        return $warpWeight * $this->meters_per_kg;
    }

    // Derive meters produced from piece count (production use)
    public function metersFromPieces(int $pieces): float
    {
        return $pieces * (float) $this->meter_per_qty;
    }

    // Derive weight from piece count (production use)
    public function weightFromPieces(int $pieces): float
    {
        return $pieces * (float) $this->weight_per_qty;
    }
}
