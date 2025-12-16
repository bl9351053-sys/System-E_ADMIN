<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Family extends Model
{
    use HasFactory;

    
    protected $fillable = [
        'family_head_name',
        'contact_number',
        'address',
        'total_members',
        'evacuation_area_id',
        'checked_in_at',
        'checked_out_at',
        'evacuated_at',
        'status',
        'special_needs'
    ];

    protected $casts = [
    'evacuated_at' => 'datetime',
];

    public function evacuationArea()
    {
        return $this->belongsTo(EvacuationArea::class);
    }

    public function evacuees()
    {
        return $this->hasMany(Evacuee::class, 'family_id');
    }
}
