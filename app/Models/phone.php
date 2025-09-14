<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class phone extends Model
{
    /** @use HasFactory<\Database\Factories\PhoneFactory> */
    protected $fillable = ['name','color','price'];
    use HasFactory;
}
