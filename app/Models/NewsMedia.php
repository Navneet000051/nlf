<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsMedia extends Model
{
    use HasFactory;
    protected $fillable = [
        'mediatype',
        'days',
        'image',
        'link',
        'title',
        'heading',
        'date',
        'description',
        'status',
        'position_by',
    ];
}
