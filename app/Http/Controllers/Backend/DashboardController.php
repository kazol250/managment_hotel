<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Backend\Floor;
use App\Models\Backend\Room;
use App\Models\Backend\RoomBookingHistory;



class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function home()
    {
        $data['page_title'] = "Dashboard";
        $data['floorscount'] = Floor::count();
        $data['roomcount'] = Room::count();

        $data['roombookingcount'] = RoomBookingHistory::select('check_in')
        ->where('status', 0)
        ->distinct()
        ->count('check_in');     

       
        $data['todayroombookingcount'] = RoomBookingHistory::whereDate('created_at', today())
            ->distinct('check_in')
            ->count('check_in');

        return view('backend.dashboard.welcome',$data);
    }



}
