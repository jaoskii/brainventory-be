<?php

namespace App\Models;

use App\Models\Concerns\UsesTenantConnection;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use UsesTenantConnection;

    protected $table = 'roles';
}
