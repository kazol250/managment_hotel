<?php

namespace App\Models\Frontend;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RelaxPlace extends Model
{
    use HasFactory;

    protected $table = 'relax_places';

    protected $fillable = [
        'title',
        'description',
        'img_back',
        'img_front',
    ];
}