<?php

namespace App\Models\Core;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Module extends Model
{
    protected $connection = 'core';

    protected $table = 'modules';

    public $timestamps = false;

    protected $fillable = [
        'code',
        'name',
        'module_group',
        'route',
        'icon',
        'sort_order',
        'is_vertical',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_vertical' => 'boolean',
        ];
    }

    public function tenantModules(): HasMany
    {
        return $this->hasMany(TenantModule::class);
    }
}
