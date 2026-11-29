<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpecialtyFeature extends Model
{
    protected $table = 'specialtyfeatures';

    protected $fillable = [
        'specialty_id',
        'title',
        'description',
        'order',
    ];
}
