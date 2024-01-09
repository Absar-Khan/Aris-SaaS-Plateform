<?php

namespace Modules\Client\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Production\Models\ProductSalePurchase;

class Client extends Model
{
    use HasFactory;

    protected $fillable = ['name','email','phone','address','description','image'];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return Client::new();
    }
    public function clientpayment()
    {
        return $this->hasMany(ClientPayment::class);
    }
    public function productsalepurchase()
    {
        return $this->hasMany(ProductSalePurchase::class);
    }
}
