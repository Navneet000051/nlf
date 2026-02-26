<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\NewsMediaDataTable;
use App\Http\Controllers\Controller;
use App\Models\NewsMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class NewsMediaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(NewsMediaDataTable $datatable)
    {
        return $datatable->render('admin.newsmedia.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.newsmedia.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $total = NewsMedia::count();
        $position_by = $total + 1;
    
       // Handle image upload
       $imagePath = null;
       if ($request->hasFile('image')) {
           $imagePath = $request->file('image')->store('newsmedia', 'public');
    
           // Delete the old image if updating an existing record
           if (!empty($request->id)) {
               $newsmedia = NewsMedia::find($request->id);
               if ($newsmedia && !empty($newsmedia->image)) {
                   Storage::disk('public')->delete($newsmedia->image);
               }
           }
       }
    
       // Determine validation rules based on media type
       $rules = [
           'days' => 'required',
           'mediatype' => 'required',
       ];
    
       if (empty($request->id) && ($request->mediatype == '1' || $request->mediatype == '2')) { // For new records
        $rules['image'] = 'required|image|mimes:jpeg,png,jpg,webp,gif|max:2048';
       }
    
       if ($request->mediatype == '2') { // Video
           $rules['title'] = 'required';
        //    $rules['link'] = 'required|url';
       } elseif ($request->mediatype == '3') { // News
           $rules['heading'] = 'required';
           $rules['date'] = 'required|date';
        //    $rules['link'] = 'required|url';
           $rules['description'] = 'required';
       }
    
            // Validate the request and handle errors
            try {
                $request->validate($rules);
            } catch (\Illuminate\Validation\ValidationException $e) {
                $errors = $e->validator->errors()->all(); // Get all error messages
                session()->flash('error', implode('<br>', $errors)); // Pass errors to session as a single notification
                return redirect()->back()->withInput();
            }
        
        // Update or create the gallery record
        if (!empty($request->id)) {
            $newsmedia = NewsMedia::find($request->id);
    
            if ($newsmedia) {
                $newsmedia->update([
                    'days' => $request->days,
                    'mediatype' => $request->mediatype,
                    'image' => isset($imagePath) ? $imagePath : $newsmedia->image, // Update image only if a new one is uploaded
                    'link' => $request->link,
                    'title' => $request->title,
                    'heading' => $request->heading,
                    'date' => $request->date,
                    'description' => $request->description,
                ]);
                Session::flash('success', 'Data updated successfully!');
            } else {
                Session::flash('error', 'Data with ID ' . $request->id . ' not found.');
            }
        } else {
            $newsmedia = new NewsMedia();
            $newsmedia->days = $request->days;
            $newsmedia->mediatype = $request->mediatype;
            $newsmedia->image = $imagePath ?? null; // Set image path or null if not provided
            $newsmedia->link = $request->link;
            $newsmedia->title = $request->title;
            $newsmedia->heading = $request->heading;
            $newsmedia->date = $request->date;
            $newsmedia->description = $request->description;
            $newsmedia->position_by = $position_by;
            $newsmedia->save();
            Session::flash('success', 'Data added successfully!');
        }
    
        // Redirect back with success or error message
        return redirect()->route('admin.newsmedia.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $editnewsmedia = NewsMedia::find($id);
        return view('admin.newsmedia.create', compact('editnewsmedia'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
