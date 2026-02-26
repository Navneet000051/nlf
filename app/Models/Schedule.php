<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;
    protected $table = 'schedules';
    protected $fillable = [
        'date',
        'time',
        'image',
        'speakerid',
        'topics',
        'venue',
        'description',
        'position_by',
    ];
    public function speakers()
    {
        return $this->belongsTo(Speaker::class, 'speakerid');
    }
    public function speaker()
{
    return $this->belongsTo(Speaker::class, 'speakerid');
}

}
