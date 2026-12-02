<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'pages' => \App\Models\Page::count(),
            'products' => \App\Models\Product::count(),
            'departments' => \App\Models\Department::count(),
            'inquiries' => \App\Models\Inquiry::count(),
            'jobs' => \App\Models\Job::count(),
            'applications' => \App\Models\Application::count(),
        ];

        $recentInquiries = \App\Models\Inquiry::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentInquiries'));
    }
}