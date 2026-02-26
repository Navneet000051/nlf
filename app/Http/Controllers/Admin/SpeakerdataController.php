<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\SpeakerDataTable;
use App\Http\Controllers\Controller;
use App\Models\Speaker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class SpeakerdataController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(SpeakerDataTable $datatable)
    {
       return $datatable->render('admin.speakerdata.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {       
        return view('admin.speakerdata.create');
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
        $total = Speaker::count();
        $position_by = $total + 1;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('speaker', 'public');

            // Delete the old image if updating an existing record
            if (!empty($request->id)) {
                $speaker = Speaker::find($request->id);
                if (!empty($speaker->image)) {
                    Storage::disk('public')->delete($speaker->image);
                }
            }
        }
        if (!empty($request->id)) {
            // Validate the incoming request data
            $request->validate([
                'name' => 'required|string|max:255',
                'designation' => 'nullable|string|max:255',
                'edition_type' => 'nullable|string|max:255',
                'description' => 'nullable',
            ]);
            $speaker = Speaker::find($request->id);
            
            if (!empty($speaker)) {
                //   dd(2);
                if ($speaker->update([
                    'name' => $request->name,
                    'designation' => $request->designation ?? null,
                    'edition_type' => $request->edition_type ?? null,
                    'description' => $request->description ?? null,
                    'image' => isset($imagePath) ? $imagePath : $speaker->image, // Update image only if a new one is uploaded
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
                'designation' => 'nullable|string|max:255',
                'edition_type' => 'nullable|string|max:255',
                'image' => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:2048', // Assuming image uploads
                 'description' =>'nullable'

            ]);
            // Create a new Show instance
            $speaker = new Speaker();
            $speaker->name = $request->name;
            $speaker->designation = $request->designation ?? null;
            $speaker->edition_type = $request->edition_type ?? null;
            $speaker->description = $request->description ?? null;
            $speaker->position_by = $position_by;
            $speaker->image = $imagePath; // Assuming you have a 'image' field in your 'speaker' table
            $speaker->save();
            Session::flash('success', 'Data added successfully!');
        }

        // Redirect back with success or error message
        return redirect()->route('admin.speakerdata.index');
    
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
       $editspeaker = Speaker::find($id);
       return view('admin.speakerdata.create', compact('editspeaker'));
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
