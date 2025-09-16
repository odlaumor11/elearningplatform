<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserAccount extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'photo',
        'lastname',
        'firstname',
        'accounttype',
        'id',
        'email',
        'password',
        'status',
    ];
}
