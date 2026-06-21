<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WarpMan extends Model
{
    use HasFactory;

    protected $table = 'warp_men';
    
    protected $fillable = [
        'name', 'phone', 'email', 'address', 'experience_years', 'status'
    ];

    protected $casts = [
        'experience_years' => 'integer'
    ];

    public function warps()
    {
        return $this->hasMany(Warp::class);
    }
    
    // Accessor for experience display
    public function getExperienceDisplayAttribute()
    {
        return $this->experience_years . ' ' . ($this->experience_years == 1 ? 'year' : 'years');
    }
    
    // Scope for active warp men
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}