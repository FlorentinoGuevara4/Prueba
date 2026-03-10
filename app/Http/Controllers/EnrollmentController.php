<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class EnrollmentController extends Controller
{

    public function index()
    {
        return Inertia::render('Enrollments/Index');
    }

    public function create()
    {
        return Inertia::render('Enrollments/Create');
    }

}
