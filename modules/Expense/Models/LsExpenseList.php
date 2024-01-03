<?php

namespace Modules\Expense\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LsExpenseList extends Model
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
        return LsExpenseList::new();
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
