<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laundry extends Model
{
    protected $fillable = [
'title',
'email',
'description',
'phone',
'whatsapp',
'logo',
'cover'
];
}
