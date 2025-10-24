<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    // Указываем какие поля можно массово заполнять
    protected $fillable = [
        'title',
        'content', 
        'author'
    ];
}