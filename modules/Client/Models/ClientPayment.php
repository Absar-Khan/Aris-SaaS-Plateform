<?php

namespace Modules\Client\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Sale\Models\Sale;
use Illuminate\Database\Eloquent\Builder;

class ClientPayment extends Model
{
    use HasFactory;

    protected $table = 'client_payments';

    protected $fillable = [
        'owner_id',
        'client_id',
        'sale_id',
        'amount',
        'Paid_by',
        'ref_no',
        'date',
        'description',
    ];

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('owner_id', function (Builder $builder) {
            $builder->where('owner_id', session('current_restaurant_id'));
        });
    }
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function livestocksale()
    {
        return $this->belongsTo(Sale::class, 'sale_id','id');
    }
}
