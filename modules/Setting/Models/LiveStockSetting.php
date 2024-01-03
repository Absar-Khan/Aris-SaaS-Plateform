<?php

namespace Modules\Setting\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LiveStockSetting extends Model
{
    use HasFactory;

    protected $fillable = ['name','currency','title','unit','address','date','phone','login','email','image'];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        // return \Modules\Setting\Database\Factories\LiveStockSetting::new();
    }
}
