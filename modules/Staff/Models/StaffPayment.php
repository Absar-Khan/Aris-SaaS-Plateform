<?php

namespace Modules\Staff\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;

class StaffPayment extends Model
{
    use HasFactory;

    protected $table = 'staff_payments';
    protected $fillable = [
        'owner_id',
        'staff_id',
        'prss_id',
        'isss_id',
        'recieve_amount',
        'Paid_by',
        'checque_no',
        'reference',
        'date',
        'description',
        'status',
        'sale_type',
    ];

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('owner_id', function (Builder $builder) {
            $builder->where('owner_id', session('current_restaurant_id'));
        });
    }
    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }
}
