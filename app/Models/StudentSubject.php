<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentSubject extends Model
{
    use SoftDeletes;
    protected $fillable = [
    'status',
    'subid',   
    'studid',
    'fullname',
    ];
}
