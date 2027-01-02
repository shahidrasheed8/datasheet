<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductModel extends Model
{
    use HasFactory;
    protected $guarded=[];

    /**
     * CAD drawings available in storage/app/cad, named after the product code.
     *
     * @return array<string, string> format => absolute path
     */
    public function cadFiles(): array
    {
        $files = [];
        foreach (['dwg', 'step', 'rfa'] as $format) {
            $path = storage_path('app/cad/'.basename($this->product_code).'.'.$format);
            if (is_file($path)) {
                $files[$format] = $path;
            }
        }

        return $files;
    }
}
