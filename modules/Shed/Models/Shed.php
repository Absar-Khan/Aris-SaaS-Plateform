<?php

namespace Modules\Shed\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Food\Models\FoodList;

class Shed extends Model
{
    use HasFactory;

    protected $table = 'sheds';

    protected $fillable = [
        'stock_id',
        'sh_no',
        'title',
        'type',
        'date',
        'description',
        'status'
    ];

    public function assignSheds()
    {
        return $this->hasMany(ShedAssign::class, 'shed_id');
    }
}
