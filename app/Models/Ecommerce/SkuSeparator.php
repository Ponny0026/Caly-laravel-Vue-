<?php

namespace App\Models\Ecommerce;

use Illuminate\Database\Eloquent\Model;

class SkuSeparator extends Model
{
    protected $fillable = ['char', 'translation_key'];
    public $timestamps = true; // o false se non usi created_at/updated_at
}
