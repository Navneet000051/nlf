<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\ScheduleDataTable;
use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\Speaker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(ScheduleDataTable $datatable)
    {
        return $datatable->render('admin.schedule.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['speakers'] = Speaker::where('status', 1)->get();
        return view('admin.schedule.create',$data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $total = Schedule::count();
        $position_by = $total + 1;
        // Handle image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('schedule', 'public');
    
            // Delete the old image if updating an existing record
            if (!empty($request->id)) {
                $schedule = Schedule::find($request->id);
                if ($schedule && !empty($schedule->image)) {
                    Storage::disk('public')->delete($schedule->image);
                }
            }
        }
  
        // Convert time input to 12-hour format with AM/PM
        $time = Carbon::createFromFormat('H:i', $request->time)->format('h:i A');
        
        // Convert speaker IDs array to a comma-separated string
        $speakerIds = is_array($request->speakerid) ? implode(',', $request->speakerid) : $request->speakerid;
    
        if (!empty($request->id)) {
            // Update existing schedule
            $schedule = Schedule::find($request->id);
    
            if (!empty($schedule)) {
                $schedule->update([
                    'date' => $request->date,
                    'time' => $time,
                    'speakerid' => $speakerIds,
                    'topics' => $request->topics,
                    'venue' => $request->venue,
                    'description' => $request->description,
                    'image' => isset($imagePath) ? $imagePath : $schedule->image, // Update image only if a new one is uploaded
                ]);
    
                Session::flash('success', 'Data updated successfully!');
            } else {
                Session::flash('error', 'Data with ID ' . $request->id . ' not found.');
            }
        } else {
            // Create a new schedule entry
            $schedule = new Schedule();
            $schedule->date = $request->date;
            $schedule->time = $time;
            $schedule->speakerid = $speakerIds;
            $schedule->position_by = $position_by;
            $schedule->topics = $request->topics;
            $schedule->venue = $request->venue;
            $schedule->description = $request->description;
            $schedule->image = $imagePath ?? null; // Set image path or null if not provided
            $schedule->save();
    
            Session::flash('success', 'Data added successfully!');
        }
    
        return redirect()->route('admin.schedule.index');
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
        $data['editschedule'] = Schedule::find($id);
        $data['speakers'] = Speaker::where('status', 1)->get();
        return view('admin.schedule.create',$data);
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
