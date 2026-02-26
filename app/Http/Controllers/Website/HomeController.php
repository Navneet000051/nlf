<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Partner;
use App\Models\Speaker;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
             $data['title'] = 'Home';
        $data['speakers'] = Speaker::where('status', 1)->orderBy('name', 'asc')->limit('15')->get();
        $data['partners'] = Partner::where('status', 1)->orderBy('id', 'desc')->get();
        $data['firstpartners'] = Partner::where(['partnertype' => 1, 'status' => 1])->orderBy('id', 'desc')->get();
        $data['secondpartners'] = Partner::where(['partnertype' => 2, 'status' => 1])->orderBy('id', 'desc')->get();
        $data['thirdpartners'] = Partner::where(['partnertype' => 3, 'status' => 1])->orderBy('id', 'desc')->get();
        $data['fourthpartners'] = Partner::where(['partnertype' => 4, 'status' => 1])->orderBy('id', 'desc')->get();
        $data['fifthpartners'] = Partner::where(['partnertype' => 5, 'status' => 1])->orderBy('id', 'desc')->get();
        $data['sixthpartners'] = Partner::where(['partnertype' => 6, 'status' => 1])->orderBy('id', 'desc')->get();
        return view('website.index', $data);
    }
    
    
    public function contact()
    {
        $data['title'] = 'Contact';
        return view('website.contact');
    }
    public function addcontact(Request $request)
    {
        // Validate the form data
        $request->validate([
            'name' => 'required',
            'mobile' => 'required|digits:10|numeric',  // Corrected rule
            'email' => 'required|email',
            'message' => 'required',
        ]);

        // Attempt to store the form data
        $contact = Contact::create([
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'message' => $request->message,
        ]);

        // Check if the data was successfully saved
        if ($contact) {
            // Flash success message to session
            session()->flash('success', 'Your message was sent successfully!');
        } else {
            // Flash error message to session
            session()->flash('error', 'Something went wrong, please try again later.');
        }

        // Redirect back to the form page
        return redirect()->back();
    }
     public function speakers()
{
    $data['title'] = 'Speakers';

    $data['speakers'] = Speaker::where('status', 1)
        ->orderBy('name', 'asc')
        ->get()
        ->groupBy('edition_type'); // 👈 grouped here

    return view('website.speakers', $data);
}
    public function privacypolicy()
    {
        $data['title'] = 'Privacy Policy';
        return view('website.privacy-policy', $data);
    }

    public function termsandconditions()
    {
        $data['title'] = 'Terms and Conditions';
        return view('website.terms-conditions', $data);
    }
    public function newsmedia()
    {
        $data['title'] = 'News Media';
        return view('website.news-media', $data);
    }
    public function schedule()
    {
        $data['title'] = 'Schedule';
        return view('website.schedule', $data);
    }

}
