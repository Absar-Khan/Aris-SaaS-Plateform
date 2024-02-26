<?php

namespace Modules\Client\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Sale\Models\LivestockSale;
use Modules\Sale\Models\Sale;

class ClientPayment extends Model
{
    use HasFactory;

    protected $fillable = [];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return ClientPayment::new();
    }
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function livestocksale()
    {
        return $this->belongsTo(Sale::class);
    }
}
