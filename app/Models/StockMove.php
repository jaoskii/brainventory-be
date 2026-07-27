<?php

namespace App\Models;

use App\Models\Concerns\UsesTenantConnection;
use Illuminate\Database\Eloquent\Model;

class StockMove extends Model
{
    use UsesTenantConnection;

    protected $table = 'stock_moves';
}
