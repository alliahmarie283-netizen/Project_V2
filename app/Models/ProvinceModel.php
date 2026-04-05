<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProvinceModel extends Model
{
    use HasFactory;
    protected $table = 'ph_province';
    protected $fillable = [
        'psgcCode',
        'provDesc',
        'regCode',
        'provCode'
    ];
}
