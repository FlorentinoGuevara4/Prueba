<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class CourseController extends Controller
{
    public function index()
    {
        return Inertia::render('Courses/Index'); // << usa Inertia
    }

    public function create()
    {
        return Inertia::render('Courses/Create'); // << usa Inertia
    }
}
