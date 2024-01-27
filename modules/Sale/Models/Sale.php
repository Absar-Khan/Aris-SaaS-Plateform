<?php

namespace Modules\Sale\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sale extends Model
{
    use HasFactory;

    protected $table = 'livestock_sales';

    protected $fillable = [
        'assign_shed_id',
        'client_id',
        'sale_date',
        'note',
        'unit_price',
        'quantity',
        'discount',
        'total',
    ];
}
