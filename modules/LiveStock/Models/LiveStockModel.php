<?php

namespace Modules\LiveStock\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LiveStockModel extends Model
{
    use HasFactory;

    protected $table = 'livestocks';

    protected $fillable = ['stock_id','type_id','name','description'];


}
