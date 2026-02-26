<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

class AuthController extends Controller
{
    public function index()
    {
        return view('admin.layout.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        if (DB::table('users')->where('email', $request->email)->count() > 0) {

           
            $user = DB::table('users')->where('email', $request->email)->first();
            $status = $user->status;

            if ($status == 1) {
                if (Auth::guard('admin')->attempt(['email' => $request->email, 'password' => $request->password])) {
                    Session::flash('success', 'Login successfully.');
                    return redirect()->route('admin.dashboard');
                     
                } else {
                    return redirect()->route('admin.login')->withInput($request->only('email'))->with('error', 'Please enter correct password');
                }
            }
            else {
                return redirect()->route('admin.login')->withInput($request->only('email'))->withErrors(['email' => 'Your Account is inactive']);
            }
        } else {
            return redirect()->route('admin.login')->withInput($request->only('email'))->with('error', 'Please enter correct email');
        }
    }
  
    
}
