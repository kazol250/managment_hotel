<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Backend\Room;
use App\Models\Backend\Floor;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class RoomController extends Controller
{
    public function index(){
        return view('backend.room.view'); 
    }

    public function roomsByFloor(Floor $floor)
    {
        $rooms = Room::where('floor_id', $floor->id)
            ->whereNull('status')
            ->select('id','floor_id','room_no','status')
            ->orderBy('room_no')
            ->get();

        return response()->json(['data' => $rooms]);
    }



    public function getRooms(Request $request)
    {
        $perPage = (int) $request->get('per_page', 10);
        $search  = trim($request->get('search', ''));

        $q = Room::query()
            ->with(['floor:id,name'])
            ->where('status', 0); 

        if ($search !== '') {
            $q->where(function($qq) use ($search){
                $qq->where('room_no', 'like', "%{$search}%")
                   ->orWhereHas('floor', function($fq) use ($search){
                       $fq->where('name', 'like', "%{$search}%");
                   });
            });
        }

        $rooms = $q->orderBy('id','desc')->paginate($perPage);

        return response()->json($rooms);
    }



    public function store(Request $request)
    {
        $data = $request->validate([
            'floor_id' => ['required', 'exists:floors,id'],
            'room_id'  => ['required', 'exists:rooms,id'],
            'acstatus'  => 'required|in:1,2',

            'price'       => ['required', 'numeric', 'min:0'],
            'room_size'   => ['required', 'string', 'max:50'],
            'max_people'  => ['required', 'integer', 'min:1'],

            'breakfast'         => ['required', Rule::in(['yes','no'])],
            'attached_bathroom' => ['required', Rule::in(['yes','no'])],
            'room_type'       => ['required', Rule::in(['Singel','Doubel'])],
            'ac_status'         => ['required', Rule::in(['Ac','Non Ac'])],
            'windows'           => ['required', Rule::in(['yes','no'])],
            'balcony'           => ['required', Rule::in(['yes','no'])],

            'image' => ['required','image','max:9096'],
        ]);

                $expected = ((int)$request->acstatus === 1) ? 'Ac' : 'Non Ac';
        if ($request->ac_status !== $expected) {
            return response()->json([
                'message' => 'Room type mismatch',
                'errors'  => ['acstatus' => ['Invalid selection']],
            ], 422);
        }

        $room = Room::where('id', $data['room_id'])
            ->where('floor_id', $data['floor_id'])
            ->whereNull('status')
            ->firstOrFail();

        $imageName = $this->uploadRoomImageToPublic($request, null);

        $room->update([
            'price' => $data['price'],
            'room_size' => $data['room_size'],
            'max_people' => $data['max_people'],
            'breakfast' => $data['breakfast'],
            'attached_bathroom' => $data['attached_bathroom'],
            'room_type' => $data['room_type'],
            'ac_status' => $data['ac_status'],
            'windows' => $data['windows'],
            'balcony' => $data['balcony'],
            'acstatus'  => $data['acstatus'],
            'image' => $imageName,
            'status' => 0, 
        ]);

        return response()->json(['message' => 'Room saved successfully (status=0) ']);
    }

   
    public function update(Request $request, Room $room)
    {
        $data = $request->validate([
            'price'       => ['required', 'numeric', 'min:0'],
            'room_size'   => ['required', 'string', 'max:50'],
            'max_people'  => ['required', 'integer', 'min:1'],
            'acstatus'    => ['required', 'integer', 'in:1,2'],
            'breakfast'         => ['required', Rule::in(['yes','no'])],
            'attached_bathroom' => ['required', Rule::in(['yes','no'])],
            'room_type'       => ['required', Rule::in(['Singel','Doubel'])],
            'ac_status'         => ['required', Rule::in(['Ac','Non Ac'])],
            'windows'           => ['required', Rule::in(['yes','no'])],
            'balcony'           => ['required', Rule::in(['yes','no'])],
            'image' => ['nullable','image','max:9096'],
        ]);
        if ($request->hasFile('image')) {
            $newName = $this->uploadRoomImageToPublic($request, $room->image);
            $room->image = $newName;
        }
        $room->price = $data['price'];
        $room->room_size = $data['room_size'];
        $room->max_people = $data['max_people'];
        $room->breakfast = $data['breakfast'];
        $room->attached_bathroom = $data['attached_bathroom'];
        $room->room_type = $data['room_type'];
        $room->ac_status = $data['ac_status'];
        $room->windows = $data['windows'];
        $room->balcony = $data['balcony'];
        $room->acstatus = $data['acstatus'];
        $room->status = 0; 
        $room->save();
        return response()->json(['message' => 'Room updated ']);
    }


    /* ========================
       Helper: public upload + filename only
       ========================= */


    private function uploadRoomImageToPublic(Request $request, ?string $oldFilename): string
    {
        $dir = public_path('room_image');
        if (!File::exists($dir)) {
            File::makeDirectory($dir, 0755, true);
        }
        if ($oldFilename) {
            $oldPath = $dir . DIRECTORY_SEPARATOR . $oldFilename;
            if (File::exists($oldPath)) File::delete($oldPath);
        }

        $file = $request->file('image');
        $name = (string) Str::uuid() . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $name);
        return $name; 
    }


    public function destroy(Room $room)

    {

        // delete image file if exists
        if ($room->image) {
            $path = public_path('room_image/'.$room->image);
            if (File::exists($path)) File::delete($path);
        }

        $room->delete();
        return response()->json(['message' => 'Room deleted ']);
    }



}
