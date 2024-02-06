<?php

namespace Modules\Vaccine\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VaccineRouting extends Model
{
    use HasFactory;

    protected $table = 'vaccine_routings';

    protected $fillable = [
        'name',
        'description',
        'status'
    ];
}
