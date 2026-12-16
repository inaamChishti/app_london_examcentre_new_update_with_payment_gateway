<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OfferedSubject extends Model
{
    use HasFactory;
    protected $fillable = [
        'examboard',
        'qualification',
        'code',
        'description',
        'session',
        'amount',
        'has_tier',
        'nea_type',
        'nea_fee',
        'practical_endorsement_fee',
    ];

    protected $casts = [
        'has_tier'                 => 'boolean',
        'nea_fee'                  => 'decimal:2',
        'practical_endorsement_fee'=> 'decimal:2',
    ];
}
