<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OneToMany extends Model
{
    use HasFactory;

    public function manyToOne()
    {
        return $this->hasMany(ManyToOne::class);
    }
}
