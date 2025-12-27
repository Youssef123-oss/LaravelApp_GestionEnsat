<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'n_appoge',
        'nom',
        'prenom',
        'email',
        'telephone',
        'photo_path',
    ];
}
