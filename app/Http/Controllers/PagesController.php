<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PagesController extends Controller
{
    public function index(Request $request){
        return view('index');
    }
    public function about(Request $request){
        return view('about');
    }

    // public function activities(Request $request){
    //     return view('pages.activities');
    // }
    // public function blog(Request $request){
    //     return view('pages.blog');
    // }

    //  public function community(Request $request){
    //     return view('pages.community');
    // }

    // public function contact(Request $request){
    //     return view('pages.contact');
    // }

    // public function cookie(Request $request){
    //     return view('pages.cookie');
    // }
}
