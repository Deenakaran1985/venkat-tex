<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoomMan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'phone', 'email', 'address', 'number_of_looms', 'loom_types', 'experience_years', 'status'
    ];

    protected $casts = [
        'loom_types' => 'array'
    ];

    public function weftEntries()
    {
        return $this->hasMany(WeftEntry::class);
    }

    public function productions()
    {
        return $this->hasMany(Production::class);
    }
}