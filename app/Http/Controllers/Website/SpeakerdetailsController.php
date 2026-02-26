<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Speaker;
use Illuminate\Http\Request;

class SpeakerdetailsController extends Controller
{
    public function index($speakerid = null)
    {
        $data['title'] = 'Speaker Details';

        // Retrieve specific speaker by ID
        $specificSpeaker = Speaker::where('id', $speakerid)->first();

        // Retrieve all active speakers
        $allSpeakers = Speaker::where('status', 1)->get();

        // Remove the specific speaker from the list of all speakers if it exists
        if ($specificSpeaker) {
            $allSpeakers = $allSpeakers->reject(function ($speaker) use ($speakerid) {
                return $speaker->id == $speakerid;
            });

            // Prepend the specific speaker to the beginning of the list
            $allSpeakers->prepend($specificSpeaker);
        }

        $data['speaker'] = $specificSpeaker;
        $data['speakers'] = $allSpeakers;
        $data['speakerdetail'] = $specificSpeaker;
        return view('website.speakerdetails', $data);
    }
}
