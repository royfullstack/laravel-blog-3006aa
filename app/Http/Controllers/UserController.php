<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(){
        return view('frontend.index');
    }
     public function about(){
        return view('frontend.about');
    }
     public function categories(){
        return view('frontend.categories');
    }
     public function stories(){
        return view('frontend.stories');
    }
}
