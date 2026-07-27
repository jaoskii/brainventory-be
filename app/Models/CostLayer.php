<?php

namespace App\Models;

use App\Models\Concerns\UsesTenantConnection;
use Illuminate\Database\Eloquent\Model;

class CostLayer extends Model
{
    use UsesTenantConnection;

    protected $table = 'cost_layers';
}
