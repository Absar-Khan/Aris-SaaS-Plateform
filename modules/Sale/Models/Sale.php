<?php

namespace Modules\Sale\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Client\Models\Client;
use Modules\Client\Models\ClientPayment;
use Modules\Shed\Models\ShedAssign;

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

    public function shed_assign()

    {
        return $this->belongsTo(ShedAssign::class, 'assign_shed_id', 'id');
    }


    public function client()

    {
        return $this->belongsTo(Client::class);
    }

    public function clientpayment()
    {
        return $this->hasMany(ClientPayment::class);
    }
}
