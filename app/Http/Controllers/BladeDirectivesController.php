<?php

namespace App\Http\Controllers;

class BladeDirectivesController extends Controller
{
    public function index() {
        return view('directives.index', ['canShow' => false, 'directives' => ['section', 'yield', 'extends', 'include']]);
    }
}
