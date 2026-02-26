<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\AboutDataTable;
use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class AboutusController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(AboutDataTable $datatable)
    {
        return $datatable->render('admin.aboutus.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.aboutus.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $total = About::count();
        $position_by = $total + 1;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('about', 'public');

            // Delete the old image if updating an existing record
            if (!empty($request->id)) {
                $about = About::find($request->id);
                if (!empty($about->image)) {
                    Storage::disk('public')->delete($about->image);
                }
            }
        }
        if (!empty($request->id)) {
            // Validate the incoming request data
            $request->validate([
                'name' => 'required|string|max:255',
                'designation' => 'required|string|max:255',
                'description' => 'required'
            ]);
            $about = About::find($request->id);
            
            if (!empty($about)) {
                //   dd($request->all());
                if ($about->update([
                    'name' => $request->name,
                    'title' => $request->title,
                    'designation' => $request->designation,
                    'description' => $request->description,
                    'image' => isset($imagePath) ? $imagePath : $about->image, // Update image only if a new one is uploaded
                ])) {
                    Session::flash('success', 'Data updated successfully!');
                } else {
                    Session::flash('error', 'Data not updated!');
                }
            } else {
                Session::flash('error', 'Data with ID ' . $request->id . ' not found.');
            }
        } else {
            $request->validate([
                'name' => 'required|string|max:255',
                'designation' => 'required|string|max:255',
                'image' => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:2048', // Assuming image uploads
                 'description' =>'required'

            ]);
            // Create a new Show instance
            $about = new About();
            $about->name = $request->name;
            $about->title = $request->title;
            $about->designation = $request->designation;
            $about->description = $request->description;
            $about->position_by = $position_by;
            $about->image = $imagePath; // Assuming you have a 'image' field in your 'speaker' table
            $about->save();
            Session::flash('success', 'Data added successfully!');
        }

        // Redirect back with success or error message
        return redirect()->route('admin.aboutus.index');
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
        $editabout = About::find($id);
        return view('admin.aboutus.create', compact('editabout'));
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