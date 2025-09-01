<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Library extends Model
{
    use HasFactory;
    protected $table = 'Librarys';
    protected $fillable = [
        'title', 
        'author', 
        'category', 
        'quantity',
        'image',

    ];

    protected $dates = ['created_at', 'updated_at'];

}
