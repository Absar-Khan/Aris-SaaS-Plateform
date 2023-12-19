<?php

namespace Modules\LiveStock\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LiveStockModel extends Model
{
    use HasFactory;

    protected $table = 'livestocks';

    protected $fillable = ['stock_id','type_id','name','description'];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    // protected static function newFactory()
    // {
    //     return \Modules\LiveStock\Database\Factories\LiveStockModel::new();
    // }
}
