<?php

namespace App\Models;

use App\Models\Concerns\UsesTenantConnection;
use Illuminate\Database\Eloquent\Model;

class DocumentLine extends Model
{
    use UsesTenantConnection;

    protected $table = 'document_lines';
}
