<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perumahan extends Model
{
    use HasFactory;
    
    protected $table = 'perumahan';

    public function rumah()
    {
        return $this->hasMany(Rumah::class);
    }
}
