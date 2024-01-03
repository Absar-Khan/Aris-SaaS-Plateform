<?php

namespace Modules\Shed\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ShedAssign extends Model
{
    use HasFactory;

    protected $table = 'assign_sheds';

    protected $fillable = [
        'stock_id',
        'livestock_id',
        'livestock_variant_id',
        'shed_id',
        'batch_no',
        'batch_title',
        'assigned_quantity',
        'assigned_date',
        'description',
    ];

}
