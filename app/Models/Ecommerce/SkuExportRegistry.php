<?php

namespace App\Models\Ecommerce;

use Illuminate\Database\Eloquent\Model;

class SkuExportRegistry extends Model
{
     protected $table = 'sku_export_registry';

    protected $fillable = [
        'sku_father',           // Father SKU
        'id_product',           // Shopify Product ID
        'sku',                  // Variant SKU
        'id_variant',           // Shopify Variant ID
        'sent_to_mago',         // bool flag for Mago export
        'date_add',             // timestamp (handled by DB)
        'user_add'              // who did the export
    ];

}
