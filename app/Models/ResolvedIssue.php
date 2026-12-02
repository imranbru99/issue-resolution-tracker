<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResolvedIssue extends Model
{
    protected $table = 'resolved_issues';

    protected $fillable = ['issue', 'opened_on', 'fix', 'owner', 'closed'];

    protected $casts = ['opened_on' => 'date', 'closed' => 'boolean'];
}
