<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\NewsMedia;
use Illuminate\Http\Request;

class NewsmediadataController extends Controller
{
    public function index()
    {
        $data['title'] = 'Home';
        $data['galleries'] = NewsMedia::where(['status'=> 1, 'mediatype' => 1])->orderBy('id', 'desc')->get();
        $data['videos'] = NewsMedia::where(['status'=> 1, 'mediatype' => 2])->orderBy('id', 'desc')->get();
        return view('website.news-media', $data);
    }
}
