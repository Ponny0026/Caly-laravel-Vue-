<?php

namespace App\Models\Ecommerce;

use Illuminate\Database\Eloquent\Model;

class SkuSegment extends Model
{
    protected $table = 'sku_segments';

    protected $fillable = [
        'type',
        'name',
        'max_length',
        'sort_order',
        'is_required',
        'separator',
        'is_combinable',
        'has_list',
        'skip_if_single',
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'is_combinable' => 'boolean',
        'has_list' => 'boolean',
        'skip_if_single' => 'boolean',
        'max_length' => 'integer',
        'sort_order' => 'integer',
    ];
}
