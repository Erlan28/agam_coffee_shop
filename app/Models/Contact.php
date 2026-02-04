<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $table = 'contacs';

    protected $fillable = [
        'name',
        'email',
        'message'
    ];
}
