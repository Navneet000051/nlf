<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        $data['title'] = 'About';
        $data['festivalMentors'] = About::where(['designation'=>1,'status'=>1])->orderBy('id','desc')->get();
        $data['festivalFounders'] = About::where(['designation'=>2,'status'=>1])->orderBy('id','desc')->get();
        $data['festivalAdvisors'] = About::where(['designation'=>3,'status'=>1])->orderBy('name','asc')->get();
        $data['festivalCommittees'] = About::where(['designation'=>4,'status'=>1])->orderBy('name','asc')->get();
        return view('website.about',$data);
    }

}
