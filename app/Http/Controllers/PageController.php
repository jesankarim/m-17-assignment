<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PageController extends Controller
{
    // Home page
    public function index()
    {
        return view('test.pages.index'); // resources/views/index.blade.php
    }

    // Resume page
    public function resume()
    {
        return view('test.pages.resume'); // resources/views/resume.blade.php
    }

    // Projects page
    public function project()
    {
        return view('test.pages.project'); // resources/views/project.blade.php
    }

    // Contact page
    public function contact()
    {
        return view('test.pages.contact'); // resources/views/contact.blade.php
    }
}
