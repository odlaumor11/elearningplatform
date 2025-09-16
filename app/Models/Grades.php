<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Grades extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'itemid',
        'subjectid',
        'faculty',
        'studentid',
        'type',
        'name',
        'fullname',
        'grade',
    ];
}
