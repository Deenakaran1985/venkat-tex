<?php
// app/Models/WeftTransaction.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeftTransaction extends Model
{
    use HasFactory;

    protected $table = 'weft_transactions';
    
    protected $fillable = [
        'transaction_no',
        'weft_master_id',
        'warp_id',
        'loom_man_id',
        'transaction_type',
        'quantity',
        'balance_before',
        'balance_after',
        'transaction_date',
        'transaction_time',
        'reference_no',
        'notes',
        'created_by'
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'balance_before' => 'decimal:2',
        'balance_after' => 'decimal:2',
        'transaction_date' => 'date'
    ];

    public function weftMaster()
    {
        return $this->belongsTo(WeftMaster::class);
    }

    public function warp()
    {
        return $this->belongsTo(Warp::class);
    }

    public function loomMan()
    {
        return $this->belongsTo(LoomMan::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Generate transaction number
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($transaction) {
            $transaction->transaction_no = 'WFT-' . date('Ymd') . '-' . str_pad(static::max('id') + 1, 5, '0', STR_PAD_LEFT);
        });
    }
}