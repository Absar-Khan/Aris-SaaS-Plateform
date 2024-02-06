<?php

namespace Modules\Vaccine\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VaccineWasted extends Model
{
    use HasFactory;

    protected $table = 'vaccine_wasted';

    protected $fillable = [
        'vaccine_id',
        'quantity',
        'description',
        'status'
    ];
}
