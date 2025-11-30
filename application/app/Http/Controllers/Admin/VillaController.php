<?php

namespace App\Http\Controllers\Admin;

use App\Models\Villa;
use App\Models\Category;
use App\Models\VillaImage;
use Illuminate\Http\Request;
use App\Rules\FileTypeValidate;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class VillaController extends Controller
{
    public function index()
    {
        $pageTitle = 'Villas';
        $villas = Villa::latest()->getSearch(['name', 'title'])->paginate(getPaginate());
        return view('admin.villa.index', compact('pageTitle', 'villas'));
    }

    public function create()
    {
        $pageTitle = 'Create Villa';
        $categories = Category::where('status', 1)->latest()->get();
        return view('admin.villa.create', compact('pageTitle', 'categories'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'category_id' => 'required|integer|exists:categories,id',

            'square_size' => 'required|numeric|min:1',
            'person_capability' => 'required|string|min:1',

            'bedroom' => 'required|integer|min:1',
            'bathroom' => 'required|integer|min:1',

            'price' => 'required|gt:0|regex:/^\d+(\.\d{1,2})?$/',
            'discount' => 'nullable|numeric|between:0,99.99',

            'features_text' => 'required|array|min:1',
            'features_text.*' => 'required|string|max:255',

            'amenities' => 'required|array|min:1',
            'amenities.*.icon' => 'required_with:amenities|string|max:255',
            'amenities.*.text' => 'required_with:amenities|string|max:255',

            'description' => 'required|string',
            'main_image' => ['required', 'max:3072', 'image', new FileTypeValidate(['jpg', 'jpeg', 'png', 'JPG', 'JPEG', 'PNG'])],

            'images' => 'required|array|min:1',
            'images.*' => ['max:3072', 'image', new FileTypeValidate(['jpg', 'jpeg', 'png', 'JPG', 'JPEG', 'PNG'])]
        ]);


        DB::beginTransaction();
        try {
            $purifier = new \HTMLPurifier();
            $villa = new Villa();
            $villa->category_id = $request->category_id;
            $villa->name = $request->name;
            $villa->title = $request->title;
            $villa->square_size = $request->square_size;
            $villa->person_capability = $request->person_capability;
            $villa->bedroom = $request->bedroom;
            $villa->bathroom = $request->bathroom;
            $villa->price = $request->price;
            $villa->discount = $request->discount;
            $villa->description = $purifier->purify($request->description);
            $villa->features = $request->features_text;
            $villa->amenities = $request->amenities;

            //main image upload
            if ($request->hasFile('main_image')) {

                try {
                    $filePath = fileUploader($request->file('main_image'), getFilePath('villa'), getFileSize('villa'), null, getFileThumbSize('villa'));
                    $villa->main_image = $filePath;
                } catch (\Exception $exp) {
                    $notify[] = ['error', "Main image couldn't be uploaded."];
                }
            }
            $villa->save();


            //images upload
            if ($request->hasFile('images')) {
                foreach ($request->images as $img) {
                    $villaImage = new VillaImage();
                    $villaImage->villa_id = $villa->id;
                    $villaImage->image = fileUploader($img, getFilePath('villa'), null, null, null);
                    $villaImage->save();
                }
            }

            DB::commit();
            $notify[] = ['success', 'Villa created successfully'];
            return back()->withNotify($notify);
        } catch (\Exception $e) {
            DB::rollBack();
            $notify[] = ['error', "Something went wrong. The villa could not be created successfully."];
            return back()->withNotify($notify);
        }
    }

    public function edit($id)
    {
        $pageTitle = 'Update';
        $categories = Category::where('status', 1)->latest()->get();
        $villa = Villa::with("villa_images")->findOrFail($id);
        return view('admin.villa.edit', compact('pageTitle', 'villa', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'category_id' => 'required|integer|exists:categories,id',

            'square_size' => 'required|numeric|min:1',
            'person_capability' => 'required|string|min:1',

            'bedroom' => 'required|integer|min:1',
            'bathroom' => 'required|integer|min:1',

            'price' => 'required|min:1|regex:/^\d+(\.\d{1,2})?$/',
            'discount' => 'nullable|numeric|between:0,99.99',

            'features_text' => 'required|array|min:1',
            'features_text.*' => 'required|string|max:255',

            'amenities' => 'required|array|min:1',
            'amenities.*.icon' => 'required_with:amenities|string|max:255',
            'amenities.*.text' => 'required_with:amenities|string|max:255',

            'description' => 'required|string',
            'main_image' => ['nullable', 'max:3072', 'image', new FileTypeValidate(['jpg', 'jpeg', 'png', 'JPG', 'JPEG', 'PNG'])],

            'images' => 'nullable|array|min:1',
            'images.*' => ['max:3072', 'image', new FileTypeValidate(['jpg', 'jpeg', 'png', 'JPG', 'JPEG', 'PNG'])]
        ]);

        DB::beginTransaction();
        try {
            $purifier = new \HTMLPurifier();
            $villa = Villa::with("villa_images")->findOrFail($id);
            $villa->category_id = $request->category_id;
            $villa->name = $request->name;
            $villa->title = $request->title;
            $villa->square_size = $request->square_size;
            $villa->person_capability = $request->person_capability;
            $villa->bedroom = $request->bedroom;
            $villa->bathroom = $request->bathroom;
            $villa->price = $request->price;
            $villa->discount = $request->discount;
            $villa->description = $purifier->purify($request->description);
            $villa->features = $request->features_text;
            $villa->amenities = array_values($request->amenities);

            //main image upload
            if ($request->hasFile('main_image')) {
                try {
                    $old =  $villa->main_image;
                    $filePath = fileUploader($request->file('main_image'), getFilePath('villa'), getFileSize('villa'), $old, getFileThumbSize('villa'));
                    $villa->main_image = $filePath;
                } catch (\Exception $exp) {
                    $notify[] = ['error', "Main image couldn't be uploaded."];
                }
            }
            $villa->save();

            //images upload
            if ($request->hasFile('images')) {
                foreach ($request->images as $img) {
                    $villaImage = new VillaImage();
                    $villaImage->villa_id = $villa->id;
                    $villaImage->image = fileUploader($img, getFilePath('villa'), null, null, null);
                    $villaImage->save();
                }
            }

            DB::commit();
            $notify[] = ['success', 'Villa updated successfully'];
            return back()->withNotify($notify);
        } catch (\Exception $e) {
            DB::rollBack();
            $notify[] = ['error', "Something went wrong. The villa could not be updated successfully."];
            return back()->withNotify($notify);
        }
    }

    public function statusUpdate($id)
    {
        $villa = Villa::findOrFail($id);
        $villa->status = ($villa->status == 1) ? 0 : 1;
        $villa->save();
        $notify[] = ['success', 'Villa status Update successfully'];
        return back()->withNotify($notify);
    }

    public function deleteImage($id)
    {
        $pageTitle = 'Update';
        $villaImage = VillaImage::findOrFail($id);
        try {
            fileManager()->removeFile(getFilePath('villa') . '/' . $villaImage->image);
            $villaImage->delete();
            $notify[] = ['success', 'Villa Image deleted successfully'];
            return back()->withNotify($notify);
        } catch (\Exception $e) {
            $notify[] = ['error', "Something went wrong. The villa Image could not be deleted."];
            return back()->withNotify($notify);
        }
    }
}
