<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomBookingHistory extends Model

{

    use HasFactory;

    protected $fillable = [
        'floor_id',
        'room_id',
        'room_number',
        'image',
        'full_name',
        'email',
        'phone',
        'nid',
        'division_id',
        'district_id',
        'thana_id',
        'pay_cash_in',
        'pay_online',
        'check_in',
        'check_out',
        'status',
        'roomprice',
        'payment_amount',
    ];

    protected $casts = [
        'check_in'  => 'date',
        'check_out' => 'date',
    ];

    public function floor(){
        return $this->belongsTo(Floor::class);
    }

    public function room(){
          return $this->belongsTo(Room::class);
    }


    public function thana(){
        return $this->belongsTo(Thana::class);
    }

    public function division(){
        return $this->belongsTo(Division::class);
    }

    public function district(){
        return $this->belongsTo(District::class);
    }



}
