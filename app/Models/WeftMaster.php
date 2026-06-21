<?php
// app/Models/WeftMaster.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeftMaster extends Model
{
    use HasFactory;

    protected $table = 'weft_master';
    
    protected $fillable = [
        'weft_code', 'weft_type', 'quality', 'count', 'color',
        'supplier_id', 'opening_balance', 'current_balance',
        'unit', 'description', 'status',
    ];

    protected $casts = [
        'count' => 'decimal:2',
        'opening_balance' => 'decimal:2',
        'current_balance' => 'decimal:2'
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function purchases()
    {
        return $this->hasMany(WeftPurchase::class);
    }

    public function transactions()
    {
        return $this->hasMany(WeftTransaction::class);
    }

    public function assignments()
    {
        return $this->hasMany(LoomWeftAssignment::class);
    }

    // Update balance
    public function updateBalance($quantity, $type)
    {
        $oldBalance = $this->current_balance;
        
        if (in_array($type, ['purchase', 'received', 'adjusted_in', 'return'])) {
            $this->increment('current_balance', $quantity);
        } elseif (in_array($type, ['issued', 'adjusted_out', 'waste'])) {
            $this->decrement('current_balance', $quantity);
        }
        
        return $this->fresh();
    }
}