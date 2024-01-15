<?php

namespace Modules\Shed\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Death extends Model
{
    use HasFactory;

    protected $table = 'deaths';

    protected $fillable = [
        'assign_shed_id',
        'quantity',
        'reason'
    ];

}
