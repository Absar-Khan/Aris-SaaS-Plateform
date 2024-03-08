<?php

namespace Modules\Expense\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;

class LsExpenseList extends Model
{
    use HasFactory;

    protected $table = 'ls_expense_lists';

    protected $fillable = [
        'owner_id',
        'lsexpensecategory_id',
        'expenseid',
        'name',
        'amount',
        'paid_amount',
        'paid_by',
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
    public function lsexpensecategory()
    {
        return $this->belongsTo(LsExpenseCategory::class);
    }
    public function expensepayment()
    {
        return $this->belongsTo(ExpensePayment::class);
    }

}
