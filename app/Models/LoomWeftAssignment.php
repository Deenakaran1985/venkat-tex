<?php
// app/Models/LoomWeftAssignment.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoomWeftAssignment extends Model
{
    use HasFactory;

    protected $table = 'loom_weft_assignments';
    
    protected $fillable = [
        'loom_man_id',
        'warp_id',
        'weft_master_id',
        'assigned_quantity',
        'used_quantity',
        'balance_quantity',
        'assignment_date',
        'assignment_time',
        'completion_date',
        'status',
        'notes'
    ];

    protected $casts = [
        'assigned_quantity' => 'decimal:2',
        'used_quantity' => 'decimal:2',
        'balance_quantity' => 'decimal:2',
        'assignment_date' => 'date',
        'completion_date' => 'date'
    ];

    public function loomMan()
    {
        return $this->belongsTo(LoomMan::class);
    }

    public function warp()
    {
        return $this->belongsTo(Warp::class);
    }

    public function weftMaster()
    {
        return $this->belongsTo(WeftMaster::class);
    }

    // Update used quantity
    public function updateUsedQuantity($quantity)
    {
        $this->increment('used_quantity', $quantity);
        $this->decrement('balance_quantity', $quantity);
        
        if ($this->balance_quantity <= 0) {
            $this->update(['status' => 'completed', 'completion_date' => now()]);
        }
        
        return $this;
    }
}