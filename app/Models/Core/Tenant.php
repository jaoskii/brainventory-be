<?php

namespace App\Models\Core;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    protected $connection = 'core';

    protected $table = 'tenants';

    protected $fillable = [
        'slug',
        'name',
        'db_name',
        'status',
        'timezone',
        'base_currency',
        'fiscal_year_start_month',
        'settings',
    ];

    protected function casts(): array
    {
        return [
            'settings' => 'array',
            'fiscal_year_start_month' => 'integer',
        ];
    }

    public function tenantUsers(): HasMany
    {
        return $this->hasMany(TenantUser::class);
    }

    public function tenantModules(): HasMany
    {
        return $this->hasMany(TenantModule::class);
    }
}
