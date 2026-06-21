<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = ['name', 'phone', 'email', 'address', 'gst_no', 'status'];

    public function weftMasters()
    {
        return $this->hasMany(WeftMaster::class);
    }

    public function weftPurchases()
    {
        return $this->hasMany(WeftPurchase::class);
    }

    public function coneStocks()
    {
        return $this->hasMany(WarpConeStock::class);
    }
}
