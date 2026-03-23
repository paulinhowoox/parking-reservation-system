<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Car extends Model
{
    protected $fillable = ['user_id', 'name', 'plate', 'model', 'color'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
