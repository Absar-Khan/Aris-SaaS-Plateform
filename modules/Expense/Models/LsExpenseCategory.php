<?php

namespace Modules\Expense\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;

class LsExpenseCategory extends Model
{
    use HasFactory;

    protected $table = 'ls_expense_categories';

    protected $fillable = [
        'owner_id',
        'name',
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
