<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CitymunModel extends Model
{
    use HasFactory;
    protected $table = 'ph_citymun';
    protected $fillable = [
        'psgcCode',
        'citymunDesc',
        'regCode',
        'provCode',
        'citymunCode'
    ];
}
