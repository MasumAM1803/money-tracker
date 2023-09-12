<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class TrackerController extends Controller
{
    public function index() {
        return Inertia::render('Dashboard');
    }

    public function create() {
        return Inertia::render('Tracker/Add');
    }

    public function edit() {
        return Inertia::render('Tracker/Edit');
    }

    public function show() {
        return Inertia::render('Tracker/Detail');
    }
}
