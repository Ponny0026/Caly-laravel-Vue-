<?php

namespace App\Models\Ecommerce;

use Illuminate\Database\Eloquent\Model;

class SkuList extends Model
{
    protected $table = 'sku_segment_lists';

    protected $fillable = [
        'segment_name',
        'segment_type',
        'values_json',
    ];

    protected $casts = [
        'values_json' => 'array',
    ];
}
