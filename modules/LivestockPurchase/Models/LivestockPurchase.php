<?php

namespace Modules\LivestockPurchase\Models;

use App\Models\Supplier;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LivestockPurchase extends Model
{
    use HasFactory;

    protected $table = 'livestock_purchases';

    protected $fillable = [
        'stock_id',
        'livestock_id',
        'livestock_variant_id',
        'supplier_id',
        'purchased_date',
        'bill_no',
        'note',
        'unit_price',
        'quantity',
        'discount',
        'total',
    ];

    public function suppliers()

    {
        return $this->hasOne(Supplier::class, 'id','supplier_id');
    }



    // protected static function newFactory()
    // {
    //     return \Modules\LivestockPurchase\Database\Factories\LivestockPurchase::new();
    // }
}
