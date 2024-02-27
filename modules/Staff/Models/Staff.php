<?php

namespace Modules\Staff\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;

class Staff extends Model
{
    use HasFactory;

    protected $table = 'staff';
    protected $fillable = ['owner_id','name', 'email', 'phone', 'address', 'receivable_amount', 'description', 'image'];

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('owner_id', function (Builder $builder) {
            $builder->where('owner_id', session('current_restaurant_id'));
        });
    }
    public function staffpayment()
    {
        return $this->hasMany(StaffPayment::class);
    }
}
