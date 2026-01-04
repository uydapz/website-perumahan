<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Konsumen extends Model
{
    use HasFactory;

    protected $table = 'konsumen';

    public function rumah()
    {
        return $this->hasMany(Rumah::class);
    }

    public function folup()
    {
        return $this->hasOne(Folup::class);
    }
}
