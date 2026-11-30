<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    public $timestamps = false;

    protected $table = 'Pelanggan';

    protected $fillable = [
        'nama',
        'email',
        'no_hp',
    ];
}
