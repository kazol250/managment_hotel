<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Backend\Floor;
use App\Models\Backend\Room;
use App\Models\Frontend\MainSlider;
use App\Models\Frontend\RelaxPlace;
use App\Models\Frontend\LuxuryRoom;
use App\Models\Backend\RoomBookinHisoty;

class HomeController extends Controller

{
    public function homepage()
    {
   
    $data['floors'] = Floor::with([
        'rooms' => function ($q) {
            $q->select('id', 'floor_id', 'room_no', 'price', 'status', 'room_type', 'ac_status');
        }
    ])->withCount([
        'rooms as rooms_count' => function ($q) {
            $q->where('status', 0);
        }
    ])->get();
        
        $data['sliders'] = MainSlider::latest()->get();
        $data['luxuryrooms'] = LuxuryRoom::latest()->get();
        $data['relaxplaces'] = RelaxPlace::latest()->get();
        return view('Frontend.page.home',$data);

    }

        
    public function bookingpage(Request $request)
    
        {
            
            $query = Room::with('floor')->where('status', 0);
            $filters = [];
            if ($request->boolean('ac')) {
                $filters[] = 1;
            }
            if ($request->boolean('nonac')) {
                $filters[] = 2; 
            }
            if (!empty($filters)) {
                $query->whereIn('acstatus', $filters);
            }
            $data['rooms'] = $query->get();
            
            return view('Frontend.page.bookingnow', $data);

        }


    public function floorRooms(Request $request, $id)

        {

            $data['floor'] = Floor::findOrFail($id);
            $query = Room::with('floor')
                ->where('status', 0)
                ->where('floor_id', $id);
            $filters = [];
            if ($request->boolean('ac')) {
                $filters[] = 1; 
            }
            if ($request->boolean('nonac')) {
                $filters[] = 2; 
            }
            if (!empty($filters)) {
                $query->whereIn('acstatus', $filters);
            }
            $data['rooms'] = $query->get();
            return view('Frontend.page.floor_rooms', $data);

        }


      public function HelpDesk()
        {
            return view('Frontend.page.helpdesk');
            
        }







}
