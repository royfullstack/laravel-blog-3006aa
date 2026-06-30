<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    //

    public function AdminDashboard(){

    
        return view('backend.admin-dashboard');
    }
    public function addpost(){
        return view('backend.add-post');
    }
    public function adacategory(){
        return view('backend.add-category');
    }
    public function category(){
        return view('backend.category');
    }
    public function posts(){
        return view('backend.posts');
    }
 
}
