<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TempleRow extends Model
{
    protected $table = 'temple_rows';

    protected $fillable = ['temple_name', 'priest_name', 'city_name', 'phone_no', 'active', 'updated_on', 'note'];

    protected $casts = ['active' => 'boolean', 'updated_on' => 'date'];
}
