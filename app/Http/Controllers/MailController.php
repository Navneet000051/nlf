<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\SendMail;
use App\Models\Contactus;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class MailController extends Controller
{
    public function index(Request $request)
    {
        // Validate request data
        $request->validate([
            'name' => 'required',
            'mobile' => 'required|digits:10',
            'email' => 'required|email',
            'message' => 'required',
        ]);

        // Store the contact data
        $contact = Contactus::create($request->all());

        if ($contact) {
            // Prepare mail data for user and admin
            $userMailData = [
                'title' => 'Thanks for Reaching Out to Koshala Literature Festival!',
                'body' => 'We appreciate your message and will get back to you soon.'
            ];

            $adminMailData = [
                'name' => $request->name,
                'email' => $request->email,
                'info' => $request->message,
            ];

            // Send mail to user and admin
            Mail::to($request->email)->send(new SendMail($userMailData, 'user'));
            Mail::to('koshalaliteraturefestival@gmail.com')->send(new SendMail($adminMailData, 'admin'));

            // Return success directly after sending emails
            return response()->json('success');
        } else {
            // If contact creation failed, return 'error'
            return response()->json('error');
        }
    }
}

