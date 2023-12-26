<?php

namespace Modules\LivestockVariant\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\LiveStock\Models\LiveStockModel;

class LivestockVariant extends Model
{
    use HasFactory;

    protected $table = 'livestock_variants';

    protected $fillable = ['livestock_id','title','description'];

    public function livestock()

    {
        return $this->belongsTo(LiveStockModel::class, 'id','livestock_id');
    }
}
