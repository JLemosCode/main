<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = ['name', 'email', 'project_types', 'message', 'source', 'read_at'];

    protected function casts(): array
    {
        return ['project_types' => 'array', 'read_at' => 'datetime'];
    }
}
