<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Quiz extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'subjectid',
        'name',
        'suffleanswers',
        'timelimit',
        'attempts',
        'seequizresponse',
        'showonequestionatatime',
        'available',
        'until',
    ];
}
