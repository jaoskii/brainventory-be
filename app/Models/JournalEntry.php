<?php

namespace App\Models;

use App\Models\Concerns\UsesTenantConnection;
use Illuminate\Database\Eloquent\Model;

class JournalEntry extends Model
{
    use UsesTenantConnection;

    protected $table = 'journal_entries';
}
