<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangayModel extends Model
{
    use HasFactory;
    protected $table = 'ph_brgy';
    protected $fillable = [
        'psgcCode',
        'brgyDesc',
        'citymunCode',
        'provCode',
        'brgyCode'
    ];
}
