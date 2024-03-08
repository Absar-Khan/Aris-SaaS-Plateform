<?php

namespace Modules\Expense\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Expense\Models\LsExpenseList;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;

class ExpensePayment extends Model
{
    use HasFactory;

    protected $table = 'expense_payments';

    protected $fillable = [
        'owner_id',
        'lsexpenselist_id',
        'due_amount',
        'paid_amount',
        'paid_by',
        'cheque_no',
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
    public function lsexpenselist()
    {
        return $this->hasMany(LsExpenseList::class);
    }

}
