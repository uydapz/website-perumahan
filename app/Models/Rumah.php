<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rumah extends Model
{
    use HasFactory;

    protected $table = 'rumah';

    public function konsumen()
    {
        return $this->belongsTo(Konsumen::class);
    }
 
    public function perumahan()
    {
        return $this->belongsTo(Perumahan::class);
    }
}
