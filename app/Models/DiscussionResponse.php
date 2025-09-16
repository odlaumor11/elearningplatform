<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DiscussionResponse extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'discussionid',
        'userid',
        'name',
        'type',
        'response',
    ];
}
