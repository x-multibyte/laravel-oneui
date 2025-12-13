<?php

namespace XMultibyte\OneUI\Http\Controllers;

use App\Http\Controllers\Controller;

class ExampleController extends Controller
{
    public function widgets()
    {
        return view('oneui::examples.widgets');
    }
    
    public function elements()
    {
        return view('oneui::examples.elements');
    }
    
    public function login()
    {
        return view('oneui::examples.login');
    }
    
    public function register()
    {
        return view('oneui::examples.register');
    }
    
    public function dashboard()
    {
        return view('oneui::examples.dashboard');
    }
}
