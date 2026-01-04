<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Folup extends Model
{
    use HasFactory;

    protected $table = 'Folup';

    public function konsumen()
    {
        return $this->belongsTo(Konsumen::class);
    }
}
