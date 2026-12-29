<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class kontak extends Model
{
    protected $fillable = ['alamat', 'email', 'telepon', 'map_iframe'];
}
