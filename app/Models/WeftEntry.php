<?php
// app/Models/WeftEntry.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeftEntry extends Model
{
    use HasFactory;

    protected $table = 'weft_entries';
    
    protected $fillable = [
        'warp_id',
        'loom_man_id',
        'weft_kgs',
        'color',
        'date',
        'time',
        'notes',
        'type',
    ];

    protected $casts = [
        'weft_kgs' => 'decimal:2',
        'date' => 'date'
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