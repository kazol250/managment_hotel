<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Models\Frontend\RelaxPlace;

class RelaxPlaceController extends Controller
{

    public function index(){

        return view('backend.relaxplace.relaxplace');
    }


    public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'title'       => 'required|string|max:255',
        'description' => 'nullable|string',
        'img_back'    => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        'img_front'   => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
    ], [
        'title.required'     => 'Title is required.',
        'img_back.required'  => 'Back image is required.',
        'img_front.required' => 'Front image is required.',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status'  => false,
            'message' => 'Validation error',
            'errors'  => $validator->errors(),
        ], 422);
    }

    $imgBackName = null;
    $imgFrontName = null;

    // Back Image Path
    $backPath = public_path('relax_back_image');

    if (!file_exists($backPath)) {
        mkdir($backPath, 0777, true);
    }

    // Front Image Path
    $frontPath = public_path('relax_front_image');

    if (!file_exists($frontPath)) {
        mkdir($frontPath, 0777, true);
    }

    // Upload Back Image
    if ($request->hasFile('img_back')) {
        $file = $request->file('img_back');
        $imgBackName = time().'_'.Str::random(8).'.'.$file->getClientOriginalExtension();
        $file->move($backPath, $imgBackName);
    }

    // Upload Front Image
    if ($request->hasFile('img_front')) {
        $file = $request->file('img_front');
        $imgFrontName = time().'_'.Str::random(8).'.'.$file->getClientOriginalExtension();
        $file->move($frontPath, $imgFrontName);
    }

    $relaxPlace = RelaxPlace::create([
        'title'       => $request->title,
        'description' => $request->description,
        'img_back'    => $imgBackName,
        'img_front'   => $imgFrontName,
    ]);

    return response()->json([
        'status'  => true,
        'message' => 'Relax place created successfully.',
        'data'    => $relaxPlace,
    ]);
}






  public function getrelaxplace(Request $request)
    {
        $perPage = (int) $request->get('per_page', 10);
        $search = trim($request->get('search', ''));

        $query = RelaxPlace::query();

        if ($search !== '') {
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
        }

        $data = $query->latest()->paginate($perPage);

        return response()->json($data);
    }




    public function update(Request $request, $id)
    {
        $relaxPlace = RelaxPlace::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'img_back'    => 'nullable|image|mimes:jpg,jpeg,png,webp,jfif|max:4096',
            'img_front'   => 'nullable|image|mimes:jpg,jpeg,png,webp,jfif|max:4096',
        ], [
            'title.required' => 'Title is required.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation error',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $backPath = public_path('relax_back_image');
        $frontPath = public_path('relax_front_image');

        if (!file_exists($backPath)) {
            mkdir($backPath, 0777, true);
        }

        if (!file_exists($frontPath)) {
            mkdir($frontPath, 0777, true);
        }

        if ($request->hasFile('img_back')) {
            if ($relaxPlace->img_back && file_exists($backPath . '/' . $relaxPlace->img_back)) {
                @unlink($backPath . '/' . $relaxPlace->img_back);
            }

            $file = $request->file('img_back');
            $imgBackName = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move($backPath, $imgBackName);
            $relaxPlace->img_back = $imgBackName;
        }

        if ($request->hasFile('img_front')) {
            if ($relaxPlace->img_front && file_exists($frontPath . '/' . $relaxPlace->img_front)) {
                @unlink($frontPath . '/' . $relaxPlace->img_front);
            }

            $file = $request->file('img_front');
            $imgFrontName = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move($frontPath, $imgFrontName);
            $relaxPlace->img_front = $imgFrontName;
        }

        $relaxPlace->title = $request->title;
        $relaxPlace->description = $request->description;
        $relaxPlace->save();

        return response()->json([
            'status'  => true,
            'message' => 'Relax place updated successfully.',
            'data'    => $relaxPlace,
        ]);
    }




 public function destroy($id)
    {
        $relaxPlace = RelaxPlace::findOrFail($id);

        $backPath = public_path('relax_back_image');
        $frontPath = public_path('relax_front_image');

        if ($relaxPlace->img_back && file_exists($backPath . '/' . $relaxPlace->img_back)) {
            @unlink($backPath . '/' . $relaxPlace->img_back);
        }

        if ($relaxPlace->img_front && file_exists($frontPath . '/' . $relaxPlace->img_front)) {
            @unlink($frontPath . '/' . $relaxPlace->img_front);
        }

        $relaxPlace->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Relax place deleted successfully.',
        ]);
    }

 




}
