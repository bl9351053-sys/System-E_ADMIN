<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evacuee extends Model
{
    use HasFactory;

    protected $fillable = [
        'family_id',
        'name',
        'age',
        'gender',
      
    ];

    protected $casts = [
        'age' => 'integer',
    ];

    public function family()
    {
        return $this->belongsTo(Family::class, 'family_id');
    }
}
