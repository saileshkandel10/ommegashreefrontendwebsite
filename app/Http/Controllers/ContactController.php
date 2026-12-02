<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $settings = \App\Models\Setting::pluck('value', 'key')->toArray();
        return view('contact.index', compact('settings'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'subject' => 'required|string|max:100',
            'company' => 'nullable|string|max:255',
            'message' => 'required|string',
            'type' => 'nullable|string|max:50',
        ]);

        $data['type'] = $data['type'] ?? 'general';
        $data['status'] = 'new';

        Inquiry::create($data);

        return redirect()->route('contact.index')->with('status', 'Thank you for your message. We will get back to you soon!');
    }
}