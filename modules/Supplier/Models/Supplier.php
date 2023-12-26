<?php

namespace Modules\Supplier\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = ['name','email','phone','address','description','image'];


    // protected static function newFactory()
    // {
    //     return \Modules\Supplier\Database\Factories\Supplier::new();
    // }
}
