<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Inertia\Inertia;

class PortfolioController extends Controller
{
    // Show the public portfolio page (anyone can see this)
    public function index()
    {
        return Inertia::render('Welcome', [
            // Send the latest saved projects to the Vue page
            'projects' => Project::latest()->get(),
        ]);
    }
}
