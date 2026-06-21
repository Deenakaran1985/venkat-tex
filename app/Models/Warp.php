<?php
// app/Models/Warp.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warp extends Model
{
    use HasFactory;

    protected $table = 'warps';
    
    protected $fillable = [
        'warp_no',
        'beam_no',
        'warp_man_id',
        'design_id',
        'beam_weight',
        'paper_weight',
        'warp_weight',
        'total_weight',
        'total_meters',
        'date',
        'time',
        'status',
        'is_completed',
        'completed_at',
        'assigned_loom_man_id',
        'assigned_loom_no',
        'weft_balance',
        'weft_closing_balance',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'completed_at' => 'datetime',
        'beam_weight' => 'decimal:2',
        'paper_weight' => 'decimal:2',
        'warp_weight' => 'decimal:2',
        'total_weight' => 'decimal:2',
        'total_meters' => 'decimal:2',
        'weft_balance' => 'decimal:2',
        'weft_closing_balance' => 'decimal:2',
    ];

    public function warpMan()
    {
        return $this->belongsTo(WarpMan::class);
    }

    public function design()
    {
        return $this->belongsTo(Design::class);
    }

    public function assignedLoomMan()
    {
        return $this->belongsTo(LoomMan::class, 'assigned_loom_man_id');
    }

    public function weftEntries()
    {
        return $this->hasMany(WeftEntry::class);
    }

    public function productions()
    {
        return $this->hasMany(Production::class);
    }
    
    // Get total weft received
    public function getTotalWeftReceivedAttribute()
    {
        return $this->weftEntries->sum('weft_kgs');
    }
    
    // Get current weft balance
    public function getCurrentWeftBalanceAttribute()
    {
        return $this->weft_balance ?? 0;
    }
}