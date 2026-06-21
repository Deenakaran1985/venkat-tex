<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Production extends Model
{
    use HasFactory;

    protected $fillable = [
        'warp_id', 'loom_man_id', 'loom_number', 'slip_number',
        'pieces', 'quantity', 'weight',
        'date', 'time',
    ];

    public function warp()
    {
        return $this->belongsTo(Warp::class);
    }

    public function loomMan()
    {
        return $this->belongsTo(LoomMan::class);
    }
}