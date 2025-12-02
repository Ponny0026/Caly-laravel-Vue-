<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModulePermission extends Model
{
    protected $table = 'module_permissions';

    protected $fillable = [
        'module_code',
        'module_name',
        'function_code',
        'function_name',
        'user_ids',
        'is_configuration',
    ];


    protected $casts = [
        'user_ids' => 'array',
        'is_configuration' => 'boolean',
    ];

    public $timestamps = true;

    public function scopeForUser($query, $userId)
    {
        return $query->whereJsonContains('user_ids', $userId);
    }

}
