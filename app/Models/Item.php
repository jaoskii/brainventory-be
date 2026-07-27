<?php

namespace App\Models;

use App\Models\Concerns\UsesTenantConnection;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use UsesTenantConnection;

    protected $table = 'items';
}
