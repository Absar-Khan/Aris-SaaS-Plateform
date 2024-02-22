<?php

namespace Modules\Supplier\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\LivestockPurchase\Models\LivestockPurchase;

class SupplierPayment extends Model
{
    use HasFactory;

    protected $fillable = [];


    public function supplier(){
        return $this->belongsTo(Supplier::class);
    }

    public function livestockpurchase()
    {
        return $this->belongsTo(LivestockPurchase::class);
    }
}
