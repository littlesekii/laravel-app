<?php

namespace App\Http\Controllers;

class MyFirstWebsiteController extends Controller
{
    public function home() {
        return view('myFirstWebsite.home');
    } 

    public function services() {
        return view('myFirstWebsite.services');
    } 

    public function contact() {
        $today = date('d/m/Y');
        return view('myFirstWebsite.contact', ['today' => $today]);
    } 
}
