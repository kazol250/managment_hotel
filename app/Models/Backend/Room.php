<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{


    use HasFactory;

     protected $fillable = 
     [
        'floor_id',
        'room_no',
        'room_size',
        'breakfast',
        'attached_bathroom',
        'max_people',
        'balcony',
        'ac_status',
        'price',
        'windows',
        'room_type',
        'max_discount',
        'status',
        'image',
        'acstatus',
    ];

        public function floor(){

        return $this->belongsTo(Floor::class, 'floor_id', 'id');
        }

        protected $appends = ['image_url'];

        public function getImageUrlAttribute()
        {
            if (!$this->image) return null;
            return asset('room_image/'.$this->image);
        }


}
