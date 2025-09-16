<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class AssignmentSubmission extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'subjectid',
        'assignmentid',
        'filename',
        'path',
        'studid',
    ];
}
