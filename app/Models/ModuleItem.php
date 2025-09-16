<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ModuleItem extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'moduleid',
        'itemtype',
        'itemid',
        'index',
        'name',
        'lock',
        'date',
        'publish',
    ];
}
