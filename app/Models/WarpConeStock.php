<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WarpConeStock extends Model
{
    protected $fillable = [
        'lot_no', 'cone_type', 'count', 'color',
        'supplier_id', 'transaction_type', 'warp_man_id',
        'cones', 'weight_kg', 'balance_cones', 'balance_weight_kg',
        'transaction_date', 'reference_no', 'notes',
    ];

    protected $casts = [
        'cones'            => 'decimal:2',
        'weight_kg'        => 'decimal:3',
        'balance_cones'    => 'decimal:2',
        'balance_weight_kg'=> 'decimal:3',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function warpMan()
    {
        return $this->belongsTo(WarpMan::class);
    }
}
