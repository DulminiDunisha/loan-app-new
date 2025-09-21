<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'name',
        'email',
        'tel',
        'occupation',
        'salary',
        'paysheet',
    ];

    protected $casts = [
        'salary' => 'float',
    ];

    //

   


}
