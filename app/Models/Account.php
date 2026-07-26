<?php

namespace App\Models;

use App\Models\Concerns\UsesTenantConnection;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use UsesTenantConnection;

    protected $table = 'accounts';
}
