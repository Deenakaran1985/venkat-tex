<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeftPurchase extends Model
{
    protected $fillable = [
        'invoice_no', 'weft_master_id', 'supplier_id',
        'quantity', 'price_per_kg', 'total_amount',
        'purchase_date', 'notes',
    ];

    protected $casts = [
        'quantity'     => 'decimal:3',
        'price_per_kg' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function weftMaster()
    {
        return $this->belongsTo(WeftMaster::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}
