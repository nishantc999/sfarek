<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        return view('pages.index');
    }
    public function about(){
        return view('pages.about');
    }
    public function contact(){
        return view('pages.contact');
    }
    public function faq(){
        return view('pages.faq');
    }
    public function gallery(){
        return view('pages.gallery');
    }

    public function event(){
        return view('pages.event');
    }
}
