<?php

namespace Modules\Vaccine\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Supplier\Models\Supplier;

class VaccinePurchase extends Model
{
    use HasFactory;

    protected $table = 'vaccine_purchases';

    protected $fillable = [
        'vaccine_id',
        'supplier_id',
        'purchased_date',
        'note',
        'unit_price',
        'quantity',
        'discount',
        'total'
    ];

    public function vaccine()

    {
        return $this->belongsTo(Vaccine::class, 'vaccine_id', 'id');
    }

    public function supplier()

    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }
}
