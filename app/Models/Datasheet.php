<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Datasheet extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function product_model()
    {
        return $this->belongsTo(ProductModel::class, 'model_id' , 'id');
    }
}
