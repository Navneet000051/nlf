<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\PartnerDataTable;
use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class PartnerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(PartnerDataTable $datatable)
    {
        return $datatable->render('admin.partner.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.partner.create');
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
        $total = Partner::count();
        $position_by = $total + 1;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('partner', 'public');

            // Delete the old image if updating an existing record
            if (!empty($request->id)) {
                $partner = Partner::find($request->id);
                if (!empty($partner->image)) {
                    Storage::disk('public')->delete($partner->image);
                }
            }
        }
        if (!empty($request->id)) {
            // $request->validate([
            //     'heading' => 'required',
            //     'subheading' => 'required'
            // ]);
            $partner = Partner::find($request->id);
            
            if (!empty($partner)) {
                //   dd(2);
                if ($partner->update([
                    'heading' => $request->heading,
                    'subheading' => $request->subheading,
                     'partnertype' => $request->partnertype,
                    'image' => isset($imagePath) ? $imagePath : $partner->image, // Update image only if a new one is uploaded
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
                // 'heading' => 'required',
                // 'subheading' => 'required',
                'image' => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:2048', // Assuming image uploads
                

            ]);
            // Create a new Show instance
           $partner = new Partner();
           $partner->heading = $request->heading;
           $partner->subheading = $request->subheading;
           $partner->partnertype = $request->partnertype;
           $partner->position_by = $position_by;
           $partner->image = $imagePath; // Assuming you have a 'image' field in your 'speaker' table
           $partner->save();
            Session::flash('success', 'Data added successfully!');
        }

        // Redirect back with success or error message
        return redirect()->route('admin.partners.index');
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
        $editpartner = Partner::find($id);
        return view('admin.partner.create', compact('editpartner'));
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
