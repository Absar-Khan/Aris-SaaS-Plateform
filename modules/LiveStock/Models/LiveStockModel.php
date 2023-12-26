<?php

namespace Modules\LiveStock\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\LivestockVariant\Models\LivestockVariant;

class LiveStockModel extends Model
{
    use HasFactory;

    protected $table = 'livestocks';

    protected $fillable = ['stock_id','type_id','name','description'];

    public function variants()

    {
        return $this->hasMany(LivestockVariant::class, 'livestock_id','id');
    }

}
