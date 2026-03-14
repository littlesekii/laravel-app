<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManyToOne extends Model
{
    use HasFactory;

    public function oneToMany()
    {
        return $this->belongsTo(OneToMany::class);
    }
}
