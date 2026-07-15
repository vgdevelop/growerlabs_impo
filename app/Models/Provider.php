<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Provider extends Model
{
    protected $fillable = ['name', 'contact_name', 'email', 'phone', 'website', 'address', 'notes', 'active'];

    protected function casts(): array
    {
        return ['active' => 'boolean'];
    }
}
