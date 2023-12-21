<?php

namespace Modules\LivestockVariant\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LivestockVariant extends Model
{
    use HasFactory;

    protected $table = 'livestock_variants';

    protected $fillable = ['livestock_id','title','description'];

    // protected static function newFactory()
    // {
    //     return \Modules\LivestockVariant\Database\Factories\LivestockVariant::new();
    // }
}
