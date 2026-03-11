<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Frontend\MainSlider;
use Illuminate\Support\Facades\File;

class MainSliderController extends Controller
{
          public function index(){
            return view('backend.mainslider.create');
        }


        public function get(Request $request)

        {

            $perPage = (int) ($request->get('per_page', 10));
            $search  = trim($request->get('search', ''));
            $q = MainSlider::query();
            if ($search !== '') {
                $q->where('id', 'like', '%' . $search . '%');
            }
            $rows = $q->orderBy('id', 'desc')->paginate($perPage);
            $rows->getCollection()->transform(function ($item) {
                $item->image_url = asset('main_slider_image/' . $item->image);
                return $item;
            });
            return response()->json($rows);
        }

 
        public function store(Request $request)

        {

          $request->validate([
          'image' => 'required|image',
        ]);
        $path = public_path('main_slider_image');
        if (!file_exists($path)) {
            mkdir($path, 0755, true);
        }
        $file = $request->file('image');
        $filename = 'slider_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move($path, $filename);
        $slider = MainSlider::create([
            'image' => $filename,
        ]);
        return response()->json([
            'success' => true,
            'message' => 'Slider created successfully',
        ]);

        }



    public function update(Request $request, $id)

        {
            
        $row = MainSlider::findOrFail($id);
        $request->validate([
            'image' => 'required|mimes:jpg,jpeg,png,webp,avif|max:5120',
        ]);
        $path = public_path('main_slider_image');
        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true);
        }
        if ($request->hasFile('image')) {
            if (!empty($row->image)) {
                $old = $path . DIRECTORY_SEPARATOR . $row->image;
                if (File::exists($old)) {
                    File::delete($old);
                }
            }
            $file = $request->file('image');
            $filename = 'slider_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($path, $filename);
            $row->image = $filename;
        }
        $row->save();
        return response()->json([
            'success' => true,
            'message' => 'Luxury Room updated successfully',
            'data' => [
                'id'        => $row->id,
                'image'     => $row->image,
                'image_url' => asset('main_slider_image/' . $row->image),
            ],
        ], 200);


        }


    public function destroy($id)

        {

        $row = MainSlider::findOrFail($id);
        $path = public_path('main_slider_image');
        $old = $path . DIRECTORY_SEPARATOR . $row->image;
        if (File::exists($old)) File::delete($old);
        $row->delete();
        return response()->json(array(
            'success' => true,
            'message' => 'Luxury Room deleted successfully',
        ));

        }

}
